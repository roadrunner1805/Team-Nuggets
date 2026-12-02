<?php
// Authentication handler: validates SQL database accounts and initializes role-based session permissions.

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Read POST values
$name = $_POST['un'] ?? $_POST['user'] ?? $_POST['name'] ?? '';
$pswd = $_POST['pw'] ?? $_POST['pswd'] ?? '';

// Only SQL database accounts are allowed.
include 'connection.inc';

$found = false;

if (!$mysqli) {
    header('Location: index.php?error=no_database');
    exit;
}

if ($stmt = $mysqli->prepare("SELECT u.password_hash, u.role_id, u.first_name, u.last_name, r.role_name FROM user_account u JOIN role r ON r.role_id = u.role_id WHERE u.email = ? AND u.account_status = 'Active'")) {
    $stmt->bind_param('s', $name);
    $stmt->execute();
    $stmt->bind_result($stored_password, $roleId, $fname, $lname, $roleName);
    $found = $stmt->fetch() === true;
    $stmt->close();
}

// Passwords are normally stored hashed. A development account added straight in SQL
// (such as 03_add_admin_login.sql) may hold a plain-text password instead: accept it only when the
// stored value isn't a hash, then save a hash in its place so it isn't left readable.
$passwordOk = false;
if ($found) {
    $isHash = !empty(password_get_info($stored_password)['algo']);
    if ($isHash) {
        $passwordOk = password_verify($pswd, $stored_password);
    } elseif ($pswd !== '' && hash_equals($stored_password, $pswd)) {
        $passwordOk = true;
        if ($update = $mysqli->prepare("UPDATE user_account SET password_hash = ? WHERE email = ?")) {
            $newHash = password_hash($pswd, PASSWORD_DEFAULT);
            $update->bind_param('ss', $newHash, $name);
            $update->execute();
            $update->close();
        }
    }
}
$mysqli->close();

if ($found) {
    if ($passwordOk) {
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


