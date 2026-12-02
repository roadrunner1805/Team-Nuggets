<?php
// Session guard: restricts protected pages to the role assigned when the user signed in.

// Include at the top of a protected page after setting $requiredRole
// ('user', 'manager', 'director' or 'admin').
session_start();

if (empty($_SESSION['authorized']) || empty($_SESSION[$requiredRole])) {
    header('Location: index.php');
    exit;
}
