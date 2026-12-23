<?php

// Start session if it has not been started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base path of the application
$app_base = "/Online-Bookstore-Management-System/App";

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: " . $app_base . "/Authentication/login.php");
    exit();
}

// Check if the user has the required role
if (isset($required_role) && $_SESSION["role"] !== $required_role) {
    header("Location: " . $app_base . "/index.php");
    exit();
}

?>
