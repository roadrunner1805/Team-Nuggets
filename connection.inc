<?php
// The real database login is kept on the server, outside the GitHub folder:
//   ../nuggets_data/connection.inc  (next to this project folder, not inside it)
// That file should set $mysqli, for example:
//   $mysqli = mysqli_connect("host", "user", "password", "database", port);
// If the file isn't there, or it can't connect, $mysqli stays null and pages show no data.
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
