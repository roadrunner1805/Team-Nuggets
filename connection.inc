<?php
$mysqli = mysqli_connect("127.0.0.1","tester","tester123","capstone_pm",8889);

// Use utf8mb4 on every connection so quoting and bound values are read the same way MySQL stores them.
// Always pass user input to queries with prepare() + bind_param(), never by adding it into the SQL string.
if ($mysqli) {
    mysqli_set_charset($mysqli, 'utf8mb4');
}

// Use utf8mb4 on every connection so quoting and bound values are read the same way MySQL stores them.
// Always pass user input to queries with prepare() + bind_param(), never by adding it into the SQL string.
if ($mysqli) {
    mysqli_set_charset($mysqli, 'utf8mb4');
}
?>