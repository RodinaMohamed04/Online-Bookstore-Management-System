<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "OnlineBookstore";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Unable to connect to the database.");
}

$conn->set_charset("utf8mb4");

?>
