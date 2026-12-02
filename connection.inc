<?php
// The database login is NOT in this GitHub folder. It lives in one file next to the project folder:
//   ../nuggets_data/connection.inc
//   - On a Mac with MAMP:  /Applications/MAMP/htdocs/nuggets_data/connection.inc  (local test database)
//   - On the Oracle server: /var/www/classproject/nuggets_data/connection.inc      (live database)
// Pulling or deploying new code never touches that file, so the database login stays the same.
// That file sets $mysqli, for example:
//   $mysqli = mysqli_connect("127.0.0.1", "user", "password", "capstone_pm", 3306);
// If the file isn't there, or it can't connect, $mysqli stays null and pages say the database isn't connected.
$mysqli = null;
$nuggetsData = dirname(__DIR__) . '/nuggets_data/connection.inc';

if (is_file($nuggetsData)) {
    try {
        include $nuggetsData;
    } catch (mysqli_sql_exception $e) {
        $mysqli = null;
    }
}

// Use utf8mb4 on every connection so quoting and bound values are read the same way MySQL stores them.
// Always pass user input to queries with prepare() + bind_param(), never by adding it into the SQL string.
if ($mysqli) {
    mysqli_set_charset($mysqli, 'utf8mb4');
}
?>
