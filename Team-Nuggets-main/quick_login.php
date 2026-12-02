<?php
// Development-only Quick Test login: maps a selected role to one fixture account for session setup only.

session_start();

$routes = [
    1 => ['page' => 'UserMenu.php', 'role' => 'User'],
    2 => ['page' => 'ManagerMenu.php', 'role' => 'Manager'],
    3 => ['page' => 'DirectorMenu.php', 'role' => 'Director'],
    4 => ['page' => 'AdminMenu.php', 'role' => 'System Admin'],
];

$roleId = filter_input(INPUT_POST, 'role_id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($routes[$roleId])) {
    header('Location: index.php');
    exit;
}

$text = file_get_contents(__DIR__ . '/ex_database/data.js');
$user = null;

if ($text !== false
    && preg_match('/\/\* JSON START \*\/.*?var exampleData = (\{.*?\});\s*\/\* JSON END \*\//s', $text, $match)) {
    $exampleData = json_decode($match[1], true);
    if (is_array($exampleData) && isset($exampleData['users'])) {
        foreach ($exampleData['users'] as $candidate) {
            if ((int)$candidate['role_id'] === $roleId && $candidate['account_status'] === 'Active') {
                $user = $candidate;
                break;
            }
        }
    }
}

if ($user === null) {
    header('Location: index.php?error=quick_login');
    exit;
}

session_regenerate_id(true);
$_SESSION['authorized'] = true;
$_SESSION['name'] = $user['email'];
$_SESSION['fullname'] = trim($user['first_name'] . ' ' . $user['last_name']);
$_SESSION['role'] = $routes[$roleId]['role'];
$_SESSION['admin'] = $roleId === 4;
$_SESSION['manager'] = in_array($roleId, [2, 4], true);
$_SESSION['director'] = in_array($roleId, [3, 4], true);
$_SESSION['user'] = in_array($roleId, [1, 4], true);

header('Location: ' . $routes[$roleId]['page']);
exit;