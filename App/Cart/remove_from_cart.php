<?php

// same prev steps
// only customers can access the shopping cart
$required_role = "Customer";

// check if the customer is logged in
require_once __DIR__ . "/../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../db.php";

// get the logged in customer's id
$user_id = $_SESSION["user_id"];

// make sure the request was sent using POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: view_cart.php");
    exit();
}

// get the book ISBN from the form
$ISBN = trim($_POST["ISBN"] ?? "");

// validate the ISBN
if (empty($ISBN)) {
    die("Invalid book ISBN.");
}

// get the customer's cart ID
$sql = "SELECT cart_id FROM Shopping_Carts WHERE customer_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$cart = $result->fetch_assoc();

$stmt->close();

// check if the customer has a cart
if (!$cart) {
    die("Shopping cart not found.");
}

$cart_id = $cart["cart_id"];

// remove the selected book from the cart
$sql = "
    DELETE FROM Cart_Items
    WHERE cart_id = ? AND ISBN = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $cart_id, $ISBN);
$stmt->execute();

// check if a book was removed
if ($stmt->affected_rows > 0) {

    // book removed akheern
    $stmt->close();

    header("Location: view_cart.php");
    exit();

} else {

    // book was not found in the cart
    $stmt->close();

    die("Book not found in your shopping cart.");
}

?>