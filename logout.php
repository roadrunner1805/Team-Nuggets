<?php
// Logout handler: destroys the signed-in session and returns the browser to the login page.

session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $cookieParameters = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $cookieParameters['path'],
        $cookieParameters['domain'],
        $cookieParameters['secure'],
        $cookieParameters['httponly']
    );
}
session_destroy();
header('Location: index.php');
exit;