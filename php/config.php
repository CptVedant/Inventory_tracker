<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "inventory_tracker";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = mysqli_connect($host, $user, $password, $database);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $error) {
    http_response_code(503);
    exit("Database unavailable. Check that MySQL is running and inventory_tracker has been imported.");
}
