<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Read POST values
$name = $_POST['un'] ?? $_POST['user'] ?? $_POST['name'] ?? '';
$pswd = $_POST['pw'] ?? $_POST['pswd'] ?? '';

// Built-in admin account. It always works, with or without the example data or a database,
// so there's always a way in. Only the password's hash is kept here.
$builtInAdminEmail = 'admin@nuggets.test';
$builtInAdminHash = '$2y$12$2a22sREQWqBnZGM18TVgFOvYpN7YCskfoAATMB5n/LQfKZpUdkpI.';

if (strtolower(trim($name)) === $builtInAdminEmail && password_verify($pswd, $builtInAdminHash)) {
    session_regenerate_id(true);
    $_SESSION['authorized'] = true;
    $_SESSION['name'] = $builtInAdminEmail;
    $_SESSION['fullname'] = 'Admin';
    $_SESSION['role'] = 'System Admin';
    $_SESSION['admin'] = true;
    $_SESSION['manager'] = true;
    $_SESSION['director'] = true;
    $_SESSION['user'] = true;
    header('Location: AdminMenu.php');
    exit;
}

// ex_database/data.js decides whether to check the example data or the real database
include 'ex_database/example_data.php';

$found = false;

if ($useExampleData) {
    $user = exampleUserByEmail($name);
    if ($user !== null && $user['account_status'] === 'Active') {
        $found = true;
        $stored_password = $user['password_hash'];
        $roleId = $user['role_id'];
        $fname = $user['first_name'];
        $lname = $user['last_name'];
        $roleName = exampleRoleName($roleId);
    }
} else {
    include 'connection.inc';

    if (!$mysqli) {
        header('Location: index.php?error=no_database');
        exit;
    }

    // Look up active accounts in the installed user_account schema.
    if ($stmt = $mysqli->prepare("SELECT u.password_hash, u.role_id, u.first_name, u.last_name, r.role_name FROM user_account u JOIN role r ON r.role_id = u.role_id WHERE u.email = ? AND u.account_status = 'Active'")) {
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $stmt->bind_result($stored_password, $roleId, $fname, $lname, $roleName);
        $found = $stmt->fetch() === true;
        $stmt->close();
    }
    $mysqli->close();
}

if ($found) {
    if (password_verify($pswd, $stored_password)) {
        switch($roleId) {
            case 1: // User
                header('Location: UserMenu.php');
                $_SESSION['admin'] = false;
                $_SESSION['manager'] = false;
                $_SESSION['director'] = false;
                $_SESSION['user'] = true;
                break;
            case 2: // Manager
                header('Location: ManagerMenu.php');
                $_SESSION['admin'] = false;
                $_SESSION['manager'] = true;
                $_SESSION['director'] = false;
                $_SESSION['user'] = false;
                break;
            case 3: // Director
                header('Location: DirectorMenu.php');
                $_SESSION['admin'] = false;
                $_SESSION['manager'] = false;
                $_SESSION['director'] = true;
                $_SESSION['user'] = false;
                break;
            case 4: // System Admin
                header('Location: AdminMenu.php');
                $_SESSION['admin'] = true;
                $_SESSION['manager'] = true;
                $_SESSION['director'] = true;
                $_SESSION['user'] = true;
                break;
            default:
                break;
        }

        if (!isset($_SESSION['admin'])) {
            header('Location: index.php?error=incorrect');
            exit;
        }

        $_SESSION['authorized'] = true;
        $_SESSION['name'] = $name;
        $_SESSION['fullname'] = $fname . ' ' . $lname;
        $_SESSION['role'] = $roleName;
        exit;
    }
}


// Incorrect login: preserve the session and show the error on the login page.
header('Location: index.php?error=incorrect');
exit;


