<?php
// db.php - mysqli connection
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'dailynews';

$mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $mysqli->connect_error]);
    exit;
}
// Set charset to utf8mb4
if (!$mysqli->set_charset('utf8mb4')) {
    // Not fatal, but log or echo message if you prefer
}