<?php

// Start session if it has not been started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../Authentication/login.php");
    exit();
}

// Check if the user has the required role
if (isset($required_role) && $_SESSION["role"] !== $required_role) {
    header("Location: ../index.php");
    exit();
}

?>
