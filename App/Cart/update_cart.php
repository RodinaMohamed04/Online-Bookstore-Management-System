
<?php

// only customers can access the shopping cart
$required_role = "Customer";

// check if the customer is logged in
require_once __DIR__ . "/../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../db.php";

// get the logged-in customer's id
$user_id = $_SESSION["user_id"];

// make sure the request was sent using POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: view_cart.php");
    exit();
}

// get the ISBN and new quantity from the form
$ISBN = trim($_POST["ISBN"] ?? "");
$quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

// validate the ISBN and quantity
if (empty($ISBN) || $quantity === false || $quantity === null || $quantity <= 0) {
    die("Invalid book or quantity.");
}

// get the customer's cart id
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

// check if the book exists in the cart and get its available stock mn table books 
$sql = "
    SELECT b.stock_quantity
    FROM Cart_Items ci
    JOIN books b ON ci.ISBN = b.ISBN
    WHERE ci.cart_id = ? AND ci.ISBN = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $cart_id, $ISBN);
$stmt->execute();

$result = $stmt->get_result();
$item = $result->fetch_assoc();

$stmt->close();

// check if the book is in the cart
if (!$item) {
    die("Book not found in your shopping cart.");
}

// check if the requested quantity is available
if ($quantity > $item["stock_quantity"]) {
    die("Requested quantity exceeds available stock.");
}

// update the book quantity in the cart
$sql = "
    UPDATE Cart_Items
    SET quantity = ?
    WHERE cart_id = ? AND ISBN = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $quantity, $cart_id, $ISBN);
$stmt->execute();

$stmt->close();

// return to the shopping cart page
header("Location: view_cart.php");
exit();

?>
