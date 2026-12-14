<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$username = "root";
$password = "";
$database = "mis-system_db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    http_response_code(500);
    exit("Database connection failed. Check config/database.php and make sure MySQL is running.");
}
$conn->set_charset("utf8mb4");
