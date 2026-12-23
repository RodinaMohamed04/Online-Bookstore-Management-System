
<?php

session_start();

// connect to the database
require_once __DIR__ . "/../db.php";

// get the current customer id
$user_id = $_SESSION["user_id"] ?? null;

// clear the shopping cart before ending the session
if ($user_id !== null) {

    $sql = "
        DELETE FROM Cart_Items
        WHERE cart_id IN (
            SELECT cart_id
            FROM Shopping_Carts
            WHERE customer_id = ?
        )
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
}

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();

?>
