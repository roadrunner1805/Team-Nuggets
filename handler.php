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

// Project_Core schema: User table with Email, PasswordHash, RoleID and UserStatus.
if ($stmt = $mysqli->prepare("SELECT u.PasswordHash, u.RoleID, u.FName, u.LName, r.RName FROM `User` u JOIN Role r ON r.RoleID = u.RoleID WHERE u.Email = ? AND u.UserStatus = 'Active'")) {

    $stmt->bind_param('s', $name);
    $stmt->execute();
    $stmt->bind_result($stored_password, $roleId, $fname, $lname, $roleName);
    if ($stmt->fetch()) {
        if (password_verify($pswd, $stored_password) || hash_equals($stored_password, $pswd)) {
            switch($roleId) {
                case '1': // Administrator
                    header('Location: AdminMenu.php');
                    $_SESSION['admin'] = true;
                    $_SESSION['manager'] = true;
                    $_SESSION['director'] = true;
                    $_SESSION['user'] = true;
                    break;
                case '2': // Manager
                    header('Location: ManagerMenu.php');
                    $_SESSION['admin'] = false;
                    $_SESSION['manager'] = true;
                    $_SESSION['director'] = false;
                    $_SESSION['user'] = false;
                    break;
                case '3': // Project Lead
                    header('Location: DirectorMenu.php');
                    $_SESSION['admin'] = false;
                    $_SESSION['manager'] = false;
                    $_SESSION['director'] = true;
                    $_SESSION['user'] = false;
                    break;
                case '4': // Employee
                case '5': // Contractor
                    header('Location: UserMenu.php');
                    $_SESSION['admin'] = false;
                    $_SESSION['manager'] = false;
                    $_SESSION['director'] = false;
                    $_SESSION['user'] = true;
                    break;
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


