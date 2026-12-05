<?php
// Database connection settings. Update these if your local MySQL settings differ.
$host = "localhost";
$username = "root";
$password = "";
$database = "restaurant_db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed. Please check includes/db_connect.php and import database/restaurant_db.sql.");
}
$conn->set_charset("utf8mb4");
?>