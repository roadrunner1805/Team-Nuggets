<?php
// Database connection: tries standard MySQL port 3306 before XAMPP/MAMP port 8889.

$mysqli = null;

// Support both the standard MySQL port (3306) and XAMPP/MAMP-style port (8889).
foreach ([3306, 8889] as $port) {
    $candidate = @mysqli_connect("127.0.0.1", "tester", "tester123", "capstone_pm", $port);
    if ($candidate) {
        $mysqli = $candidate;
        break;
    }
}

// Use utf8mb4 on every connection so quoting and bound values are read the same way MySQL stores them.
// Always pass user input to queries with prepare() + bind_param(), never by adding it into the SQL string.
if ($mysqli) {
    mysqli_set_charset($mysqli, 'utf8mb4');
}
?>