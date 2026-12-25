
<?php

// only customers can access the shopping cart
$required_role = "Customer";

// check if the customer is logged in
require_once __DIR__ . "/../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../db.php";
require_once __DIR__ . "/../includes/discount.php";
// get the ID of the logged-in customer
$user_id = $_SESSION["user_id"];

// get all books inside the customer's shopping cart
$sql = "
    SELECT
        b.ISBN,
        b.title,
        b.selling_price,
        b.stock_quantity,
        ci.quantity
    FROM Shopping_Carts sc
    JOIN Cart_Items ci ON sc.cart_id = ci.cart_id
    JOIN books b ON ci.ISBN = b.ISBN
    WHERE sc.customer_id = ?
";

// prepare the SQL query
$stmt = $conn->prepare($sql);

// set the customer id in the query
$stmt->bind_param("i", $user_id);

// execute the query
$stmt->execute();

// get the query results
$result = $stmt->get_result();

// create an empty array to store cart items
$cart_items = [];

// initialize the total amount
$total_amount = 0;

// loop through all cart items
while ($item = $result->fetch_assoc()) {

    // calc subtotal for each book
    $item["subtotal"] = $item["selling_price"] * $item["quantity"];

    $total_amount += $item["subtotal"];

    // store the book information in the cart array
    $cart_items[] = $item;
}

// close the prepared statement
$stmt->close();

// Calculate the total number of book copies
$total_items = array_sum(array_column($cart_items, "quantity"));

// Calculate Christmas discount
$pricing = getCartDiscount($total_amount, $total_items);

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Shopping Cart</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>My Shopping Cart</h1>

    <?php if (empty($cart_items)): ?>

        <!-- display a message if the cart is empty -->
        <p>Your shopping cart is empty.</p>

    <?php else: ?>

        <!-- display the books in a table -->
        <table border="1" cellpadding="10">

            <tr>
                <th>Book</th>
                <th>ISBN</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($cart_items as $item): ?>

                <tr>

                    <!-- display book title -->
                    <td>
                        <?php echo htmlspecialchars($item["title"]); ?>
                    </td>

                    <!-- display book ISBN -->
                    <td>
                        <?php echo htmlspecialchars($item["ISBN"]); ?>
                    </td>

                    <!-- display book price -->
                    <td>
                        <?php echo number_format($item["selling_price"], 2); ?>
                    </td>

                    <!-- display book quantity -->
                    <td>
                        <?php echo htmlspecialchars($item["quantity"]); ?>
                    </td>

                    <!-- display book subtotal -->
                    <td>
                        <?php echo number_format($item["subtotal"], 2); ?>
                    </td>

                    <td>

                        <!-- form to update book quantity -->
                        <form action="update_cart.php" method="POST">

                            <input
                                type="hidden"
                                name="ISBN"
                                value="<?php echo htmlspecialchars($item["ISBN"]); ?>"
                            >

                            <input
                                type="number"
                                name="quantity"
                                min="1"
                                max="<?php echo $item["stock_quantity"]; ?>"
                                value="<?php echo $item["quantity"]; ?>"
                                required
                            >

                            <button type="submit">Update</button>

                        </form>

                        <!-- form to remove book from the cart -->
                        <form action="remove_from_cart.php" method="POST">

                            <input
                                type="hidden"
                                name="ISBN"
                                value="<?php echo htmlspecialchars($item["ISBN"]); ?>"
                            >

                            <button type="submit">Remove</button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

        <!-- display the total cart amount -->
        <h3>
    Subtotal: <?php echo number_format($total_amount, 2); ?>
</h3>

<?php if ($pricing["eligible"]): ?>

    <p class="discount-banner">
        Christmas discount applied: 10% off!
    </p>

    <h3>
        Christmas Discount (10%):
        -<?php echo number_format($pricing["discount"], 2); ?>
    </h3>

<?php endif; ?>

<h3>
    Total Amount: <?php echo number_format($pricing["total"], 2); ?>
</h3>

        <!-- link to the checkout page -->
        <a href="../Orders/checkout.php">Proceed to Checkout</a>

    <?php endif; ?>
<script src="../assets/click.js"></script>
</body>
</html>
