<?php
// Loaded as a script right after ex_database/data.js.
// When the example data is off, this fills the same lists data.js would (team, managers, projects, tasks)
// with the real records from the database, so the boards and forms show what's saved on the server.

require __DIR__ . '/common.php';

header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: no-store');

if ($useExampleData) {
    echo "// Example data is on (ex_database/data.js), so nothing is loaded from the database.\n";
    exit;
}

if (empty($_SESSION['authorized'])) {
    http_response_code(403);
    echo "// Not signed in.\n";
    exit;
}

$db = apiDatabase();
if ($db === null) {
    echo "console.error('The database is not connected.');\n";
    exit;
}

$userId = currentUserId($db);

// ----- People -----
$team = [];
$managers = [];
$managerIds = [];
$userIdByName = new stdClass();

$result = $db->query(
    "SELECT user_id, role_id, first_name, last_name
     FROM user_account
     WHERE account_status = 'Active'
     ORDER BY user_id"
);
foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
    $name = $row['first_name'] . ' ' . $row['last_name'];
    $userIdByName->$name = (int)$row['user_id'];
    if ((int)$row['role_id'] === 1) {
        $team[] = $name;
    }
    if ((int)$row['role_id'] === 2) {
        $managers[] = $name . ' (Manager)';
        $managerIds[] = (int)$row['user_id'];
    }
}

// ----- Projects (not archived) -----
$projects = [];
$result = $db->query(
    "SELECT p.project_id, p.project_name, p.due_date, p.manager_note, s.status_name,
            p.project_owner_id, CONCAT(u.first_name, ' ', u.last_name) AS owner_name
     FROM project AS p
     JOIN status AS s ON s.status_id = p.status_id
     JOIN user_account AS u ON u.user_id = p.project_owner_id
     WHERE p.is_archived = FALSE
     ORDER BY p.project_id"
);
foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
    $projects[] = [
        'id' => (int)$row['project_id'],
        'name' => $row['project_name'],
        'manager' => $row['owner_name'],
        'managerId' => (int)$row['project_owner_id'],
        'due' => $row['due_date'] ?? '',
        'status' => $row['status_name'],
        'note' => $row['manager_note'] ?? '',
    ];
}

// ----- Tasks (every task, like the example data) -----
// The person shown is the first one assigned. "requested" is the newest pending status request.
$tasks = [];
$result = $db->query(
    "SELECT t.task_id, t.task_name, t.task_description, t.task_type, t.planned_minutes, t.actual_minutes,
            t.due_date, t.completion_date, t.manager_note, s.status_name,
            p.project_id, p.project_name,
            a.assigned_to, CONCAT(u.first_name, ' ', u.last_name) AS user_name,
            rs.status_name AS requested_status, r.request_note
     FROM task AS t
     JOIN status AS s ON s.status_id = t.status_id
     JOIN project AS p ON p.project_id = t.project_id
     LEFT JOIN task_assignment AS a ON a.task_assignment_id = (
         SELECT MIN(task_assignment_id) FROM task_assignment WHERE task_id = t.task_id)
     LEFT JOIN user_account AS u ON u.user_id = a.assigned_to
     LEFT JOIN status_change_request AS r ON r.request_id = (
         SELECT MAX(request_id) FROM status_change_request
         WHERE task_id = t.task_id AND approval_status = 'Pending')
     LEFT JOIN status AS rs ON rs.status_id = r.requested_status_id
     ORDER BY t.task_id"
);
foreach ($result->fetch_all(MYSQLI_ASSOC) as $row) {
    $tasks[] = [
        'id' => (int)$row['task_id'],
        'name' => $row['task_name'],
        'description' => $row['task_description'] ?? '',
        'type' => $row['task_type'] ?? '',
        'project' => $row['project_name'],
        'projectId' => (int)$row['project_id'],
        'user' => $row['user_name'] ?? 'Unassigned',
        'userId' => $row['assigned_to'] === null ? null : (int)$row['assigned_to'],
        'planned' => (int)$row['planned_minutes'],
        'actual' => (int)$row['actual_minutes'],
        'due' => $row['due_date'] ?? '',
        'done' => $row['completion_date'] ?? '',
        'status' => $row['status_name'],
        'requested' => $row['requested_status'] ?? '',
        'requestNote' => $row['request_note'] ?? '',
        'note' => $row['manager_note'] ?? '',
    ];
}

$db->close();

// JSON_HEX_* keeps names like "</script>" from breaking out of the script
$flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
echo 'team = ' . json_encode($team, $flags) . ";\n";
echo 'managers = ' . json_encode($managers, $flags) . ";\n";
echo 'managerIds = ' . json_encode($managerIds, $flags) . ";\n";
echo 'userIdByName = ' . json_encode($userIdByName, $flags) . ";\n";
echo 'projects = ' . json_encode($projects, $flags) . ";\n";
echo 'tasks = ' . json_encode($tasks, $flags) . ";\n";
echo 'currentUserId = ' . json_encode($userId) . ";\n";
echo 'currentUser = ' . json_encode($_SESSION['fullname'] ?? '', $flags) . ";\n";
