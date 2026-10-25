<?php
session_start();

$routes = [
    1 => ['page' => 'UserMenu.php', 'role' => 'User'],
    2 => ['page' => 'ManagerMenu.php', 'role' => 'Level One Manager'],
    3 => ['page' => 'DirectorMenu.php', 'role' => 'Director'],
    4 => ['page' => 'AdminMenu.php', 'role' => 'System Admin'],
];

$roleId = filter_input(INPUT_POST, 'role_id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($routes[$roleId])) {
    header('Location: index.php');
    exit;
}

include 'connection.inc';

$stmt = $mysqli->prepare(
    "SELECT email, first_name, last_name
     FROM user_account
     WHERE role_id = ? AND account_status = 'Active'
     ORDER BY user_id
     LIMIT 1"
);
$stmt->bind_param('i', $roleId);
$stmt->execute();
$stmt->bind_result($email, $firstName, $lastName);

if (!$stmt->fetch()) {
    $stmt->close();
    $mysqli->close();
    header('Location: index.php?error=quick_login');
    exit;
}

$stmt->close();
$mysqli->close();
session_regenerate_id(true);

$_SESSION['authorized'] = true;
$_SESSION['name'] = $email;
$_SESSION['fullname'] = trim($firstName . ' ' . $lastName);
$_SESSION['role'] = $routes[$roleId]['role'];
$_SESSION['admin'] = $roleId === 4;
$_SESSION['manager'] = in_array($roleId, [2, 4], true);
$_SESSION['director'] = in_array($roleId, [3, 4], true);
$_SESSION['user'] = in_array($roleId, [1, 4], true);

header('Location: ' . $routes[$roleId]['page']);
exit;