<?php
// Write API: validates JSON actions and role permissions, then persists changes in the SQL database.
// The page scripts call it through saveToServer() in scripts/server.js:
//   POST api/save.php  {"action": "...", ...}  ->  {"ok": true, ...} or {"ok": false, "error": "..."}
// Every action checks the signed-in role first, and all values go in through prepare() + bind_param().

require __DIR__ . '/common.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reply($data, $code = 200)
{
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function fail($message, $code = 400)
{
    reply(['ok' => false, 'error' => $message], $code);
}

// Only same-site page scripts can send this: a JSON body plus the custom header
if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'saveToServer'
    || stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
    fail('Bad request.');
}
if (empty($_SESSION['authorized'])) {
    fail('Your session ended. Sign in again.', 401);
}

$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in) || !isset($in['action']) || !is_string($in['action'])) {
    fail('Bad request.');
}
$action = $in['action'];

// Which session flag each action needs (see handler.php: admin, director, manager, user)
$needs = [
    'create_account' => 'admin', 'set_account_status' => 'admin', 'reset_password' => 'admin',
    'remove_forgot' => 'admin', 'restore_task' => 'admin',
    'create_project' => 'director', 'edit_project' => 'director',
    'create_task' => 'manager', 'edit_task' => 'manager', 'delete_task' => 'manager',
    'move_task' => 'manager', 'approve' => 'manager', 'deny' => 'manager',
    'send_back_task' => 'manager', 'send_back_project' => 'manager',
    'user_move_task' => 'user', 'submit_update' => 'user',
];
if (!isset($needs[$action])) {
    fail('Unknown action.');
}
if (empty($_SESSION[$needs[$action]])) {
    fail('Your role can\'t do that.', 403);
}

$db = apiDatabase();
if ($db === null) {
    fail('The database is not connected.', 500);
}
$me = currentUserId($db);


// ----- Reading values from the request -----

function text($in, $key, $max, $required = true)
{
    $value = isset($in[$key]) && is_scalar($in[$key]) ? trim((string)$in[$key]) : '';
    if ($required && $value === '') {
        fail('Missing ' . str_replace('_', ' ', $key) . '.');
    }
    if (mb_strlen($value) > $max) {
        fail(ucfirst(str_replace('_', ' ', $key)) . ' is too long (' . $max . ' characters at most).');
    }
    return $value;
}

function number($in, $key, $allowNull = false)
{
    $value = $in[$key] ?? null;
    if ($allowNull && ($value === null || $value === '')) {
        return null;
    }
    if (is_int($value) && $value >= 0) {
        return $value;
    }
    if (is_string($value) && ctype_digit($value) && strlen($value) < 10) {
        return (int)$value;
    }
    fail('Bad ' . str_replace('_', ' ', $key) . '.');
}

function date_value($in, $key)
{
    $value = text($in, $key, 10);
    $date = DateTime::createFromFormat('Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        fail('Bad date.');
    }
    return $value;
}

function choice($in, $key, $allowed)
{
    $value = text($in, $key, 50);
    if (!in_array($value, $allowed, true)) {
        fail('Bad ' . str_replace('_', ' ', $key) . '.');
    }
    return $value;
}

// Some records must name who did something (approved_by, created_by...).
// The built-in admin has no account row, so it can't do those.
function needAccount($me)
{
    if ($me === null) {
        fail('Sign in with your own account to do this. The built-in admin has no account in the database.');
    }
    return $me;
}

function run($db, $sql, $types = '', ...$values)
{
    $stmt = $db->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$values);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : null;
    $affected = $stmt->affected_rows;
    $stmt->close();
    return $rows ?? $affected;
}

function taskRow($db, $taskId)
{
    $rows = run($db,
        'SELECT t.task_id, t.is_archived, s.status_name
         FROM task AS t JOIN status AS s ON s.status_id = t.status_id
         WHERE t.task_id = ?', 'i', $taskId);
    if (!$rows) {
        fail('That task no longer exists. Reload the page.', 404);
    }
    return $rows[0];
}

// Changes a task's status and keeps the rest in step:
// Completed sets the completion date, Archive archives it (shown under Admin > Archive and recovery),
// and moving out of Archive restores it.
function setTaskStatus($db, $taskId, $status, $me, $archiveReason = 'Moved to Archive on the board')
{
    $task = taskRow($db, $taskId);
    $statusId = statusId($db, $status);
    if ($statusId === null) {
        fail('Bad status.');
    }

    run($db,
        'UPDATE task SET status_id = ?,
                completion_date = CASE WHEN ? = "Completed" THEN COALESCE(completion_date, CURDATE())
                                       WHEN ? = "Archive" THEN completion_date
                                       ELSE NULL END
         WHERE task_id = ?', 'issi', $statusId, $status, $status, $taskId);

    if ($status === 'Archive' && !$task['is_archived']) {
        $by = needAccount($me);
        run($db, 'UPDATE task SET is_archived = TRUE WHERE task_id = ?', 'i', $taskId);
        run($db, 'INSERT INTO archive_record (task_id, archived_by, archive_reason) VALUES (?, ?, ?)',
            'iis', $taskId, $by, $archiveReason);
    } elseif ($status !== 'Archive' && $task['is_archived']) {
        run($db, 'UPDATE task SET is_archived = FALSE WHERE task_id = ?', 'i', $taskId);
        run($db, 'UPDATE archive_record SET restored_date = NOW() WHERE task_id = ? AND restored_date IS NULL',
            'i', $taskId);
    }
}

// Any request still waiting is dropped when a manager changes the task directly
function cancelPendingRequests($db, $taskId)
{
    run($db,
        "UPDATE status_change_request SET approval_status = 'Cancelled'
         WHERE task_id = ? AND approval_status = 'Pending'", 'i', $taskId);
}

function setAssignee($db, $taskId, $userId, $me)
{
    $by = needAccount($me);
    $found = run($db, "SELECT user_id FROM user_account WHERE user_id = ? AND account_status = 'Active'", 'i', $userId);
    if (!$found) {
        fail('That person can\'t be assigned. Reload the page.');
    }
    run($db, 'DELETE FROM task_assignment WHERE task_id = ? AND assigned_to <> ?', 'ii', $taskId, $userId);
    run($db,
        'INSERT INTO task_assignment (task_id, assigned_to, assigned_by) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE assigned_to = assigned_to', 'iii', $taskId, $userId, $by);
}

$boardStatuses = ['Not Started', 'WIP', 'Completed', 'Archive', 'Suspended'];
$projectStatuses = ['Not Started', 'WIP', 'Completed', 'Suspended', 'On Hold'];
$taskTypes = ['Feature', 'Bug fix', 'Improvement', 'Research', 'Documentation', 'Testing', 'Meeting', 'Other'];


try {
    $db->begin_transaction();
    $result = ['ok' => true];

    switch ($action) {

        // ----- Admin -----

        case 'create_account':
            $first = text($in, 'first_name', 60);
            $last = text($in, 'last_name', 60);
            $email = strtolower(text($in, 'email', 254));
            $password = text($in, 'password', 72);
            $roleId = number($in, 'role_id');
            $managerId = number($in, 'manager_id', true);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $email === 'admin@nuggets.test') {
                fail('Bad email.');
            }
            if (!in_array($roleId, [1, 2, 3, 4], true)) {
                fail('Bad role.');
            }
            if (strlen($password) < 8) {
                fail('The temporary password is too short.');
            }
            if (run($db, 'SELECT user_id FROM user_account WHERE email = ?', 's', $email)) {
                fail('Someone already has ' . $email . '. Reload the page to get the next free email.', 409);
            }
            if ($managerId !== null
                && !run($db, "SELECT user_id FROM user_account WHERE user_id = ? AND role_id IN (2, 3) AND account_status = 'Active'", 'i', $managerId)) {
                fail('Pick who they report to again.');
            }
            $zone = run($db, 'SELECT MIN(country_timezone_id) AS id FROM country_timezone')[0]['id'];
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $hasUsername = (bool)run($db, "SHOW COLUMNS FROM user_account LIKE 'username'");

            if ($hasUsername) {
                $baseUsername = strtolower(preg_replace('/[^a-z0-9]/i', '', $first . $last));
                $baseUsername = substr($baseUsername ?: 'user', 0, 45);
                $username = $baseUsername;
                $suffix = 2;
                while (run($db, 'SELECT user_id FROM user_account WHERE username = ?', 's', $username)) {
                    $username = substr($baseUsername, 0, 42) . $suffix;
                    $suffix++;
                }

                run($db,
                    'INSERT INTO user_account (role_id, manager_id, created_by, country_timezone_id, first_name, last_name, email, username, password_hash)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    'iiiisssss', $roleId, $managerId, $me, $zone, $first, $last, $email, $username, $hash);
            } else {
                run($db,
                    'INSERT INTO user_account (role_id, manager_id, created_by, country_timezone_id, first_name, last_name, email, password_hash)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    'iiiissss', $roleId, $managerId, $me, $zone, $first, $last, $email, $hash);
            }
            $result['user_id'] = $db->insert_id;
            break;

        case 'set_account_status':
            $userId = number($in, 'user_id');
            $status = choice($in, 'status', ['Active', 'Inactive', 'Locked']);
            if ($userId === $me && $status !== 'Active') {
                fail('You can\'t lock or deactivate your own account.');
            }
            run($db, 'UPDATE user_account SET account_status = ? WHERE user_id = ?', 'si', $status, $userId);
            break;

        case 'reset_password':
            $email = strtolower(text($in, 'email', 254));
            $password = text($in, 'password', 72);
            if (strlen($password) < 8) {
                fail('The temporary password is too short.');
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $changed = run($db, 'UPDATE user_account SET password_hash = ?, forgot = FALSE WHERE email = ?', 'ss', $hash, $email);
            if ($changed === 0 && !run($db, 'SELECT user_id FROM user_account WHERE email = ?', 's', $email)) {
                fail('That account no longer exists.', 404);
            }
            break;

        case 'remove_forgot':
            $email = strtolower(text($in, 'email', 254));
            run($db, 'UPDATE user_account SET forgot = FALSE WHERE email = ?', 's', $email);
            break;

        case 'restore_task':
            $taskId = number($in, 'task_id');
            $task = taskRow($db, $taskId);
            if (!$task['is_archived']) {
                fail('That task isn\'t archived any more. Reload the page.', 409);
            }
            setTaskStatus($db, $taskId, 'Not Started', $me);
            break;


        // ----- Director -----

        case 'create_project':
            $name = text($in, 'name', 150);
            $ownerId = number($in, 'owner_id');
            $due = date_value($in, 'due');
            if (strtolower($name) === 'all projects') {
                fail('A project can\'t be named "All Projects".');
            }
            if (!run($db, "SELECT user_id FROM user_account WHERE user_id = ? AND account_status = 'Active'", 'i', $ownerId)) {
                fail('Pick the manager again.');
            }
            $statusId = statusId($db, 'Not Started');
            run($db, 'INSERT INTO project (project_owner_id, status_id, project_name, due_date) VALUES (?, ?, ?, ?)',
                'iiss', $ownerId, $statusId, $name, $due);
            $result['project_id'] = $db->insert_id;
            break;

        case 'edit_project':
            $projectId = number($in, 'project_id');
            $name = text($in, 'name', 150);
            $ownerId = number($in, 'owner_id');
            $due = date_value($in, 'due');
            $status = choice($in, 'status', $projectStatuses);
            if (strtolower($name) === 'all projects') {
                fail('A project can\'t be named "All Projects".');
            }
            if (!run($db, 'SELECT user_id FROM user_account WHERE user_id = ?', 'i', $ownerId)) {
                fail('Pick the manager again.');
            }
            $statusId = statusId($db, $status);
            run($db,
                'UPDATE project SET project_name = ?, project_owner_id = ?, due_date = ?, status_id = ?,
                        completion_date = CASE WHEN ? = "Completed" THEN COALESCE(completion_date, CURDATE()) ELSE NULL END
                 WHERE project_id = ?', 'sisisi', $name, $ownerId, $due, $statusId, $status, $projectId);
            break;


        // ----- Manager -----

        case 'create_task':
            $by = needAccount($me);
            $projectId = number($in, 'project_id');
            $userId = number($in, 'user_id');
            $name = text($in, 'name', 150);
            $description = text($in, 'description', 5000);
            $type = choice($in, 'type', $taskTypes);
            $planned = number($in, 'planned');
            $due = date_value($in, 'due');
            if (!run($db, 'SELECT project_id FROM project WHERE project_id = ? AND is_archived = FALSE', 'i', $projectId)) {
                fail('Pick the project again.');
            }
            $statusId = statusId($db, 'Not Started');
            run($db,
                'INSERT INTO task (project_id, status_id, created_by, task_name, task_description, task_type, planned_minutes, due_date)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                'iiisssis', $projectId, $statusId, $by, $name, $description, $type, $planned, $due);
            $taskId = $db->insert_id;
            setAssignee($db, $taskId, $userId, $me);
            $result['task_id'] = $taskId;
            break;

        case 'edit_task':
            $taskId = number($in, 'task_id');
            taskRow($db, $taskId);
            $name = text($in, 'name', 150);
            $description = text($in, 'description', 5000);
            $type = choice($in, 'type', $taskTypes);
            $userId = number($in, 'user_id');
            $planned = number($in, 'planned');
            $due = date_value($in, 'due');
            $status = choice($in, 'status', $boardStatuses);
            run($db,
                'UPDATE task SET task_name = ?, task_description = ?, task_type = ?, planned_minutes = ?, due_date = ?
                 WHERE task_id = ?', 'sssisi', $name, $description, $type, $planned, $due, $taskId);
            setAssignee($db, $taskId, $userId, $me);
            if ($status !== taskRow($db, $taskId)['status_name']) {
                cancelPendingRequests($db, $taskId);
                setTaskStatus($db, $taskId, $status, $me);
            }
            break;

        case 'delete_task':
            $taskId = number($in, 'task_id');
            taskRow($db, $taskId);
            $linked = run($db,
                'SELECT (SELECT COUNT(*) FROM issue WHERE task_id = ?) + (SELECT COUNT(*) FROM kpi WHERE task_id = ?) AS n',
                'ii', $taskId, $taskId)[0]['n'];
            if ($linked > 0) {
                fail('This task has issues or KPIs logged against it, so it can\'t be deleted. Move it to Archive instead.', 409);
            }
            foreach (['status_change_request', 'task_assignment', 'notification', 'archive_record'] as $table) {
                run($db, "DELETE FROM $table WHERE task_id = ?", 'i', $taskId);
            }
            run($db, 'DELETE FROM task WHERE task_id = ?', 'i', $taskId);
            break;

        case 'move_task':
            $taskId = number($in, 'task_id');
            $status = choice($in, 'status', $boardStatuses);
            cancelPendingRequests($db, $taskId);
            run($db, 'UPDATE task SET manager_note = NULL WHERE task_id = ?', 'i', $taskId);
            setTaskStatus($db, $taskId, $status, $me);
            break;

        case 'approve':
            $by = needAccount($me);
            $taskId = number($in, 'task_id');
            $request = run($db,
                "SELECT r.request_id, s.status_name FROM status_change_request AS r
                 JOIN status AS s ON s.status_id = r.requested_status_id
                 WHERE r.task_id = ? AND r.approval_status = 'Pending'
                 ORDER BY r.request_id DESC LIMIT 1", 'i', $taskId);
            if (!$request) {
                fail('That request was already handled. Reload the page.', 409);
            }
            run($db,
                "UPDATE status_change_request SET approval_status = 'Approved', reviewed_by = ?, review_date = NOW()
                 WHERE request_id = ?", 'ii', $by, $request[0]['request_id']);
            cancelPendingRequests($db, $taskId);
            run($db, 'UPDATE task SET manager_note = NULL WHERE task_id = ?', 'i', $taskId);
            setTaskStatus($db, $taskId, $request[0]['status_name'], $me);
            break;

        case 'deny':
            $by = needAccount($me);
            $taskId = number($in, 'task_id');
            $reason = text($in, 'reason', 480);
            $changed = run($db,
                "UPDATE status_change_request SET approval_status = 'Rejected', reviewed_by = ?, review_date = NOW()
                 WHERE task_id = ? AND approval_status = 'Pending'", 'ii', $by, $taskId);
            if ($changed === 0) {
                fail('That request was already handled. Reload the page.', 409);
            }
            $note = 'Denied: ' . $reason;
            run($db, 'UPDATE task SET manager_note = ? WHERE task_id = ?', 'si', $note, $taskId);
            break;

        case 'send_back_task':
            $taskId = number($in, 'task_id');
            $due = date_value($in, 'due');
            $note = text($in, 'note', 500);
            cancelPendingRequests($db, $taskId);
            setTaskStatus($db, $taskId, 'WIP', $me);
            run($db, 'UPDATE task SET due_date = ?, manager_note = ? WHERE task_id = ?', 'ssi', $due, $note, $taskId);
            break;

        case 'send_back_project':
            $projectId = number($in, 'project_id');
            $due = date_value($in, 'due');
            $note = text($in, 'note', 500);
            $statusId = statusId($db, 'WIP');
            $changed = run($db,
                'UPDATE project SET due_date = ?, status_id = ?, completion_date = NULL, manager_note = ? WHERE project_id = ?',
                'sisi', $due, $statusId, $note, $projectId);
            if ($changed === 0 && !run($db, 'SELECT project_id FROM project WHERE project_id = ?', 'i', $projectId)) {
                fail('That project no longer exists. Reload the page.', 404);
            }
            break;


        // ----- User (only their own tasks) -----

        case 'user_move_task':
        case 'submit_update':
            $by = needAccount($me);
            $taskId = number($in, 'task_id');
            $task = taskRow($db, $taskId);
            if (!run($db, 'SELECT task_id FROM task_assignment WHERE task_id = ? AND assigned_to = ?', 'ii', $taskId, $by)) {
                fail('That task isn\'t assigned to you.', 403);
            }
            $free = ['Not Started', 'WIP'];

            if ($action === 'user_move_task') {
                // Moving between Not Started and WIP doesn't need approval
                $status = choice($in, 'status', $free);
                if (!in_array($task['status_name'], $free, true)) {
                    fail('That move needs your manager\'s approval.', 403);
                }
                cancelPendingRequests($db, $taskId);
                setTaskStatus($db, $taskId, $status, $me);
                break;
            }

            $actual = number($in, 'actual');
            $note = text($in, 'note', 500, false);
            $requested = isset($in['requested']) && $in['requested'] !== '' ? choice($in, 'requested', $boardStatuses) : '';
            run($db, 'UPDATE task SET actual_minutes = ? WHERE task_id = ?', 'ii', $actual, $taskId);
            if ($requested !== '' && $requested !== $task['status_name']) {
                if ($actual === 0) {
                    fail('Enter your actual hours before submitting.');
                }
                cancelPendingRequests($db, $taskId);
                $statusId = statusId($db, $requested);
                $note = $note === '' ? null : $note;
                run($db,
                    'INSERT INTO status_change_request (task_id, requested_by, requested_status_id, request_note)
                     VALUES (?, ?, ?, ?)', 'iiis', $taskId, $by, $statusId, $note);
            }
            break;
    }

    $db->commit();
    reply($result);
} catch (mysqli_sql_exception $e) {
    $db->rollback();
    error_log('api/save.php ' . $action . ': ' . $e->getMessage());
    fail('The database couldn\'t save that (' . $e->getCode() . ').', 500);
}
