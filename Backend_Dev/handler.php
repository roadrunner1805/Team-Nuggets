<?php session_start(); ?>
<?php
    include 'header.html';
?>

<?php

// show errors for debugging (remove in production)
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

// Full database schema uses user_account with role_id and password_hash.
if ($stmt = $mysqli->prepare("SELECT password_hash, role_id FROM user_account WHERE email = ? AND account_status = 'Active'")) {

    $stmt->bind_param('s', $name);
    $stmt->execute();
    $stmt->bind_result($stored_password, $roleId);
    if ($stmt->fetch()) {
        if (password_verify($pswd, $stored_password) || hash_equals($stored_password, $pswd)) {
            switch($roleId) {
                case '4': // System Admin
                    header('Location: AdminMenu.php');
                    $_SESSION['manager'] = true;
                    $_SESSION['director'] = true;
                    $_SESSION['user'] = true;
                    break;
                case '2': // Level One Manager
                    header('Location: ManagerMenu.php');
                    $_SESSION['manager'] = true;
                    $_SESSION['director'] = false;
                    $_SESSION['user'] = false;
                    break;
                case '3': // Director
                    header('Location: DirectorMenu.php');
                    $_SESSION['manager'] = false;
                    $_SESSION['director'] = true;
                    $_SESSION['user'] = false;
                    break;
                case '1': // User
                    header('Location: UserMenu.php');
                    $_SESSION['manager'] = false;
                    $_SESSION['director'] = false;
                    $_SESSION['user'] = true;
                    break;
            }
            $_SESSION['authorized'] = true;
            $_SESSION['name'] = $name;
            $stmt->close();
            $mysqli->close();
            exit;
        }
    }
    $stmt->close();
}


// Incorrect login: preserve the session and show the error on the login page.
header('Location: collector.php?error=incorrect');
exit;


?>

<html>
    <head>
    <meta charset="utf-8">
    <title>Log in handler</title>
    <link rel="stylesheet" href="style.css">
    <style>
    </style>
</head>
<body>
   
</body>
</html>