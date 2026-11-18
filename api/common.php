<?php
// Shared setup for api/data.php and api/save.php.
// Both only run against the real database (when ex_database/data.js has useExampleData = false).

session_start();

include __DIR__ . '/../ex_database/example_data.php';

// Turn mysqli errors into exceptions so a failed query never looks like a success
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function apiDatabase()
{
    static $db = null;
    if ($db === null) {
        $mysqli = null;
        try {
            include __DIR__ . '/../connection.inc';
        } catch (mysqli_sql_exception $e) {
            $mysqli = null;
        }
        $db = $mysqli ?: false;
    }
    return $db ?: null;
}

// The signed-in person's user_id, or null for the built-in admin (it has no database row)
function currentUserId($db)
{
    $email = $_SESSION['name'] ?? '';
    $stmt = $db->prepare('SELECT user_id FROM user_account WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ? (int)$row['user_id'] : null;
}

function statusId($db, $statusName)
{
    $stmt = $db->prepare('SELECT status_id FROM status WHERE status_name = ?');
    $stmt->bind_param('s', $statusName);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ? (int)$row['status_id'] : null;
}
