<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Read POST values
$name = $_POST['un'] ?? $_POST['user'] ?? $_POST['name'] ?? '';
$pswd = $_POST['pw'] ?? $_POST['pswd'] ?? '';

// Database connection
include 'connection.inc';

if (!$mysqli) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Look up active accounts in the installed user_account schema.
if ($stmt = $mysqli->prepare("SELECT u.password_hash, u.role_id, u.first_name, u.last_name, r.role_name FROM user_account u JOIN role r ON r.role_id = u.role_id WHERE u.email = ? AND u.account_status = 'Active'")) {

    $stmt->bind_param('s', $name);
    $stmt->execute();
    $stmt->bind_result($stored_password, $roleId, $fname, $lname, $roleName);
    if ($stmt->fetch()) {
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
                $stmt->close();
                $mysqli->close();
                header('Location: index.php?error=incorrect');
                exit;
            }

            $_SESSION['authorized'] = true;
            $_SESSION['name'] = $name;
            $_SESSION['fullname'] = $fname . ' ' . $lname;
            $_SESSION['role'] = $roleName;
            $stmt->close();
            $mysqli->close();
            exit;
        }
    }
    $stmt->close();
}


// Incorrect login: preserve the session and show the error on the login page.
header('Location: index.php?error=incorrect');
exit;


