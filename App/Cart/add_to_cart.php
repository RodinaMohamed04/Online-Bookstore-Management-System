
<?php

// only customers can access the shopping cart
$required_role = "Customer";

// check if the customer is logged in
require_once __DIR__ . "/../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../db.php";

// get the logged-in customer's id
$user_id = $_SESSION["user_id"];

// check if the request was sent using POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: view_cart.php");
    exit();
}

// get the book ISBN and quantity from the form
$ISBN = trim($_POST["ISBN"] ?? "");
$quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

// validate the ISBN and quantity
if (empty($ISBN) || $quantity === false || $quantity === null || $quantity <= 0) {
    die("Invalid book or quantity.");
}

// check if the book exists and get its available stock
$sql = "SELECT stock_quantity FROM books WHERE ISBN = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $ISBN);
$stmt->execute();

$result = $stmt->get_result();
$book = $result->fetch_assoc();

$stmt->close();

// check if the book was found
if (!$book) {
    die("Book not found.");
}

// check if the book is available
if ($book["stock_quantity"] <= 0) {
    die("This book is currently out of stock.");
}

// get the customer's cart id
$sql = "SELECT cart_id FROM Shopping_Carts WHERE customer_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$cart = $result->fetch_assoc();

$stmt->close();

// create a new cart if the customer does not have one
if (!$cart) {

    $sql = "INSERT INTO Shopping_Carts (customer_id) VALUES (?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    // get the id of the newly created cart
    $cart_id = $conn->insert_id;

    $stmt->close();

} else {

    // use the existing cart
    $cart_id = $cart["cart_id"];
}

// check if the book is already in the cart
$sql = "
    SELECT quantity
    FROM Cart_Items
    WHERE cart_id = ? AND ISBN = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $cart_id, $ISBN);
$stmt->execute();

$result = $stmt->get_result();
$existing_item = $result->fetch_assoc();

$stmt->close();

// calculate the new total quantity
$new_quantity = $quantity;

if ($existing_item) {
    $new_quantity += $existing_item["quantity"];
}

// check if the requested quantity exceeds available stock
if ($new_quantity > $book["stock_quantity"]) {
    die("Requested quantity exceeds available stock.");
}

// add the book or update its quantity if it already exists
if ($existing_item) {

    $sql = "
        UPDATE Cart_Items
        SET quantity = ?
        WHERE cart_id = ? AND ISBN = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $new_quantity, $cart_id, $ISBN);

} else {

    $sql = "
        INSERT INTO Cart_Items (cart_id, ISBN, quantity)
        VALUES (?, ?, ?)
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isi", $cart_id, $ISBN, $quantity);
}

// execute the insert or update query
$stmt->execute();

$stmt->close();

// return to the shopping cart page
header("Location: view_cart.php");
exit();

?>
