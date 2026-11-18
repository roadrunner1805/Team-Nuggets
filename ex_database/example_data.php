<?php
// Reads ex_database/data.js so the PHP pages use the same example data as the JavaScript.
// $useExampleData comes from the "var useExampleData = true;" line at the top of data.js.
// Each function below gives the same rows as the database query it stands in for.

$exampleText = file_get_contents(__DIR__ . '/data.js');
$useExampleData = preg_match('/^var useExampleData = true;/m', $exampleText) === 1;
$exampleData = null;

if ($useExampleData) {
    $start = strpos($exampleText, '/* JSON START */');
    $end = strpos($exampleText, '/* JSON END */');
    $json = substr($exampleText, $start, $end - $start);
    // Keep only the { ... } after "var exampleData ="
    $json = substr($json, strpos($json, '{'), strrpos($json, '}') - strpos($json, '{') + 1);
    $exampleData = json_decode($json, true);
}


// ----- Small lookups -----

function exampleUser($userId)
{
    global $exampleData;
    foreach ($exampleData['users'] as $user) {
        if ($user['id'] === $userId) {
            return $user;
        }
    }
    return null;
}

function exampleRoleName($roleId)
{
    global $exampleData;
    foreach ($exampleData['roles'] as $role) {
        if ($role['id'] === $roleId) {
            return $role['name'];
        }
    }
    return '';
}

function exampleTask($taskId)
{
    global $exampleData;
    foreach ($exampleData['tasks'] as $task) {
        if ($task['id'] === $taskId) {
            return $task;
        }
    }
    return null;
}

// A task is still open while it isn't Completed, Archive or Suspended
function exampleTaskIsOpen($task)
{
    return !in_array($task['status'], ['Completed', 'Archive', 'Suspended'], true);
}


// ----- Sign in -----

// The first active account with this role (Quick Test logins)
function exampleFirstUserWithRole($roleId)
{
    global $exampleData;
    foreach ($exampleData['users'] as $user) {
        if ($user['role_id'] === $roleId && $user['account_status'] === 'Active') {
            return $user;
        }
    }
    return null;
}

function exampleUserByEmail($email)
{
    global $exampleData;
    foreach ($exampleData['users'] as $user) {
        if ($user['email'] === $email) {
            return $user;
        }
    }
    return null;
}


// ----- Admin page -----

// Every account, newest first
function exampleAccounts()
{
    global $exampleData;
    $rows = [];
    foreach (array_reverse($exampleData['users']) as $user) {
        $manager = $user['manager_id'] === null ? null : exampleUser($user['manager_id']);
        $rows[] = [
            'user_id' => $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'account_status' => $user['account_status'],
            'role_id' => $user['role_id'],
            'role_name' => exampleRoleName($user['role_id']),
            'manager_name' => $manager === null ? null : $manager['first_name'] . ' ' . $manager['last_name'],
        ];
    }
    return $rows;
}

function exampleForgotRequests()
{
    global $exampleData;
    $rows = [];
    foreach ($exampleData['users'] as $user) {
        if ($user['forgot']) {
            $rows[] = [
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'email' => $user['email'],
                'updated_at' => $user['forgot_date'],
            ];
        }
    }
    usort($rows, fn($a, $b) => [$a['last_name'], $a['first_name']] <=> [$b['last_name'], $b['first_name']]);
    return $rows;
}

// Archived tasks that haven't been restored, newest first
function exampleArchivedTasks()
{
    global $exampleData;
    $rows = [];
    foreach ($exampleData['archive'] as $record) {
        $task = $record['task_id'] === null ? null : exampleTask($record['task_id']);
        if ($task === null || $record['restored_date'] !== null || !$task['archived']) {
            continue;
        }
        $by = exampleUser($record['archived_by']);
        $rows[] = [
            'task_id' => $task['id'],
            'task_name' => $task['name'],
            'archived_date' => $record['archived_date'],
            'archived_by_first_name' => $by['first_name'],
            'archived_by_last_name' => $by['last_name'],
            'archived_by_role' => exampleRoleName($by['role_id']),
        ];
    }
    usort($rows, fn($a, $b) => strcmp($b['archived_date'], $a['archived_date']));
    return $rows;
}


// ----- Director page -----

// Active projects with their task counts, soonest deadline first
function exampleProjects()
{
    global $exampleData;
    $today = date('Y-m-d');
    $rows = [];
    foreach ($exampleData['projects'] as $project) {
        if ($project['archived']) {
            continue;
        }
        $completed = 0;
        $total = 0;
        $behind = 0;
        foreach ($exampleData['tasks'] as $task) {
            if ($task['project_id'] !== $project['id'] || $task['archived']) {
                continue;
            }
            $total++;
            if ($task['status'] === 'Completed') {
                $completed++;
            }
            if (exampleTaskIsOpen($task) && $task['due_date'] !== null && $task['due_date'] < $today) {
                $behind++;
            }
        }
        $owner = exampleUser($project['owner_id']);
        $rows[] = [
            'project_id' => $project['id'],
            'project_owner_id' => $project['owner_id'],
            'project_name' => $project['name'],
            'due_date' => $project['due_date'],
            'completion_date' => $project['completion_date'],
            'status_name' => $project['status'],
            'owner_first_name' => $owner['first_name'],
            'owner_last_name' => $owner['last_name'],
            'completed_tasks' => $completed,
            'total_tasks' => $total,
            'behind_tasks' => $behind,
        ];
    }
    usort($rows, fn($a, $b) => [$a['due_date'] === null, $a['due_date'], $a['project_name']] <=> [$b['due_date'] === null, $b['due_date'], $b['project_name']]);
    return $rows;
}

// Every task that isn't archived (for the Director Overview and "Tasks on time")
function exampleActiveTasks()
{
    global $exampleData;
    $rows = [];
    foreach ($exampleData['tasks'] as $task) {
        if (!$task['archived']) {
            $rows[] = ['due_date' => $task['due_date'], 'completion_date' => $task['completion_date'], 'status_name' => $task['status']];
        }
    }
    return $rows;
}


// ----- Manager page -----

// Every issue, newest first
function exampleIssues()
{
    global $exampleData;
    $rows = [];
    foreach ($exampleData['issues'] as $issue) {
        $task = $issue['task_id'] === null ? null : exampleTask($issue['task_id']);
        $rows[] = [
            'issue_name' => $issue['name'],
            'issue_type' => $issue['type'],
            'start_time' => $issue['start_time'],
            'completion_time' => $issue['completion_time'],
            'issue_status' => $issue['status'],
            'task_name' => $task === null ? null : $task['name'],
        ];
    }
    usort($rows, fn($a, $b) => strcmp($b['start_time'], $a['start_time']));
    return $rows;
}

// Open tasks that are overdue, due by the end of this week ($weekEnd), or have an open issue
function exampleDelays($weekEnd)
{
    global $exampleData;
    $soon = $weekEnd;
    $rows = [];
    foreach ($exampleData['tasks'] as $task) {
        if ($task['archived'] || !exampleTaskIsOpen($task)) {
            continue;
        }

        $openIssues = [];
        foreach ($exampleData['issues'] as $issue) {
            if ($issue['task_id'] === $task['id'] && $issue['status'] !== 'Resolved') {
                $openIssues[] = $issue['name'];
            }
        }
        $dueSoon = $task['due_date'] !== null && $task['due_date'] <= $soon;
        if (!$dueSoon && !$openIssues) {
            continue;
        }
        sort($openIssues);

        $people = [];
        foreach ($task['assigned_to'] as $userId) {
            $people[] = exampleUser($userId);
        }
        usort($people, fn($a, $b) => [$a['last_name'], $a['first_name']] <=> [$b['last_name'], $b['first_name']]);
        $names = array_map(fn($p) => $p['first_name'] . ' ' . $p['last_name'], $people);

        $rows[] = [
            'task_name' => $task['name'],
            'due_date' => $task['due_date'],
            'status_name' => $task['status'],
            'assignees' => $names ? implode(', ', $names) : null,
            'open_issues' => $openIssues ? implode(', ', $openIssues) : null,
        ];
    }
    usort($rows, fn($a, $b) => [$a['due_date'] === null, $a['due_date']] <=> [$b['due_date'] === null, $b['due_date']]);
    return $rows;
}
