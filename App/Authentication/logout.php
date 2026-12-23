<?php

session_start();

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}

// Check if user is logged in
$user_id = $_SESSION["user_id"] ?? null;
$role = $_SESSION["role"] ?? null;

// Connect to database only for customers
if ($user_id !== null && $role === "Customer") {

    require_once __DIR__ . "/../db.php";

    // Clear the current customer's cart items
    $sql = "
        DELETE FROM Cart_Items
        WHERE cart_id IN (
            SELECT cart_id
            FROM Shopping_Carts
            WHERE customer_id = ?
        )
    ";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
    }
}

// End the session
session_unset();
session_destroy();

// Redirect to login
header("Location: login.php");
exit();

?>
