<?php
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

// Quick Test logins only work while the example data is on (ex_database/data.js)
include 'ex_database/example_data.php';

if (!$useExampleData) {
    header('Location: index.php');
    exit;
}

$user = exampleFirstUserWithRole($roleId);
if ($user === null) {
    header('Location: index.php?error=quick_login');
    exit;
}
$email = $user['email'];
$firstName = $user['first_name'];
$lastName = $user['last_name'];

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