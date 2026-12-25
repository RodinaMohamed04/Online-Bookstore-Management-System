<?php
$required_role = "Customer";
require_once "../includes/auth_check.php";
require_once "../db.php";
require_once "../includes/discount.php";

// Validate credit card number using Luhn Algorithm
function isValidCardNumber($cardNumber) {
    $cardNumber = preg_replace('/\s+/', '', $cardNumber);

    if (!ctype_digit($cardNumber) ||
        strlen($cardNumber) < 13 ||
        strlen($cardNumber) > 19) {
        return false;
    }

    $sum = 0;
    $double = false;

    for ($i = strlen($cardNumber) - 1; $i >= 0; $i--) {
        $digit = (int) $cardNumber[$i];

        if ($double) {
            $digit *= 2;

            if ($digit > 9) {
                $digit -= 9;
            }
        }

        $sum += $digit;
        $double = !$double;
    }

    return $sum % 10 === 0;
}

// Validate card expiry date (MM/YY)
function isValidExpiryDate($expiryDate) {
    if (!preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/', $expiryDate, $matches)) {
        return false;
    }

    $month = (int) $matches[1];
    $year = 2000 + (int) $matches[2];

    // Create a DateTime object for the last day of the expiry month
    $expiry = new DateTime("$year-$month-01");
    $expiry->modify('last day of this month');
    $expiry->setTime(23, 59, 59);

    return $expiry >= new DateTime('now');
}

$user_id = $_SESSION["user_id"];

$payment_error = "";
$order_success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["place_order"])) {

    $card_number = trim($_POST["card_number"] ?? "");
    $expiry_date = trim($_POST["expiry_date"] ?? "");

    if (!isValidCardNumber($card_number)) {
        $payment_error = "Invalid credit card number.";
    } elseif (!isValidExpiryDate($expiry_date)) {
        $payment_error = "Invalid or expired card date.";
    } else {

        $conn->begin_transaction();

        try {

            // Lock cart books and re-check available stock
            $sql = "
                SELECT
                    b.book_id,
                    b.ISBN,
                    b.title,
                    b.selling_price,
                    b.stock_quantity,
                    ci.quantity
                FROM Shopping_Carts sc
                JOIN Cart_Items ci ON sc.cart_id = ci.cart_id
                JOIN books b ON ci.ISBN = b.ISBN
                WHERE sc.customer_id = ?
                FOR UPDATE
            ";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();

            $result = $stmt->get_result();
            $checkout_items = $result->fetch_all(MYSQLI_ASSOC);

            $stmt->close();

            if (empty($checkout_items)) {
                throw new Exception("Your shopping cart is empty.");
            }

            // Validate stock again while rows are locked
            foreach ($checkout_items as $item) {

                if ($item["quantity"] <= 0) {
                    throw new Exception(
                        "Invalid quantity for book: " . $item["title"]
                    );
                }

                if ($item["quantity"] > $item["stock_quantity"]) {
                    throw new Exception(
                        "Insufficient stock for book: " . $item["title"]
                    );
                }
            }

            // Calculate the final order total using locked database values
            $subtotal = 0;
            $total_items = 0;

            foreach ($checkout_items as $item) {
                $subtotal += $item["selling_price"] * $item["quantity"];
                $total_items += $item["quantity"];
            }

        // Christmas discount applied on the server, not trusted from the browser
        $pricing = getCartDiscount($subtotal, $total_items);
        $total_amount = $pricing["total"];

            // Create customer order
            $sql = "
                INSERT INTO Customer_Orders
                    (user_id, total_amount, payment_status)
                VALUES (?, ?, 'Paid')
            ";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("id", $user_id, $total_amount);
            $stmt->execute();

            // Get the newly created order ID
            $order_id = $conn->insert_id;

            $stmt->close();

            // Insert order items
            $sql = "
                INSERT INTO Order_Items
                    (order_id, book_id, quantity, unit_price)
                VALUES (?, ?, ?, ?)
            ";

            $item_stmt = $conn->prepare($sql);

            foreach ($checkout_items as $item) {

                $book_id = $item["book_id"];
                $quantity = $item["quantity"];
                $unit_price = $item["selling_price"];

                $item_stmt->bind_param(
                    "iiid",
                    $order_id,
                    $book_id,
                    $quantity,
                    $unit_price
                );

                $item_stmt->execute();
            }

            $item_stmt->close();

            // Deduct purchased quantities from book stock
            $sql = "
                UPDATE books
                SET stock_quantity = stock_quantity - ?
                WHERE book_id = ? AND stock_quantity >= ?
            ";

            $stock_stmt = $conn->prepare($sql);

            foreach ($checkout_items as $item) {

                $quantity = $item["quantity"];
                $book_id = $item["book_id"];

                $stock_stmt->bind_param(
                    "iii",
                    $quantity,
                    $book_id,
                    $quantity
                );

                $stock_stmt->execute();

                if ($stock_stmt->affected_rows !== 1) {
                    throw new Exception(
                        "Failed to update stock for book: " . $item["title"]
                    );
                }
            }

            $stock_stmt->close();

            // Clear customer's cart after successful checkout
            $sql = "
                DELETE ci
                FROM Cart_Items ci
                JOIN Shopping_Carts sc ON ci.cart_id = sc.cart_id
                WHERE sc.customer_id = ?
            ";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

            $conn->commit();

            $payment_error = "Order placed successfully! Order ID: " . $order_id;
            $order_success = true;

        } catch (Exception $e) {
            $conn->rollback();
            $payment_error = $e->getMessage();
        }
    }
}

// Get customer's cart items (after any checkout attempt)
$sql = "
    SELECT
        b.book_id,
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

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$cart_items = [];
$total_amount = 0;
$stock_errors = [];

while ($item = $result->fetch_assoc()) {

    $item["subtotal"] = $item["selling_price"] * $item["quantity"];

    if ($item["quantity"] <= 0) {
        $stock_errors[] = $item["title"] . ": Invalid quantity.";
    } elseif ($item["quantity"] > $item["stock_quantity"]) {
        $stock_errors[] = $item["title"]
            . ": Requested quantity exceeds available stock.";
    }

    $total_amount += $item["subtotal"];
    $cart_items[] = $item;
}

$stmt->close();
$display_items = array_sum(array_column($cart_items, "quantity"));
$display_pricing = getCartDiscount($total_amount, $display_items);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

    <?php if ($order_success): ?>

        <div class="success-message"><?= htmlspecialchars($payment_error) ?></div>
        <a href="order_history.php">View My Orders</a>

    <?php else: ?>

        <?php if (!empty($payment_error)): ?>
            <div class="error-message"><?= htmlspecialchars($payment_error) ?></div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>

            <p>Your shopping cart is empty.</p>
            <a href="../Books/index.php">Browse Books</a>

        <?php elseif (!empty($stock_errors)): ?>

            <p>Cannot proceed with checkout:</p>
            <?php foreach ($stock_errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
            <a href="../Cart/view_cart.php">Back to Cart</a>

        <?php else: ?>

            <h2>Checkout</h2>

            <table border="1" cellpadding="10">
                <tr>
                    <th>Book</th>
                    <th>ISBN</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>

                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item["title"]) ?></td>
                        <td><?= htmlspecialchars($item["ISBN"]) ?></td>
                        <td><?= htmlspecialchars($item["quantity"]) ?></td>
                        <td><?= number_format($item["selling_price"], 2) ?></td>
                        <td><?= number_format($item["subtotal"], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <?php if ($display_pricing["eligible"]): ?>
                <p class="discount-banner">Christmas discount applied: 10% off!</p>
            <?php endif; ?>

            <h3>Subtotal: <?= number_format($total_amount, 2) ?></h3>

            <?php if ($display_pricing["eligible"]): ?>
                <h3>Christmas Discount (10%): -<?= number_format($display_pricing["discount"], 2) ?></h3>
            <?php endif; ?>

            <h3>Total Amount: <?= number_format($display_pricing["total"], 2) ?></h3>

            <h3>Payment Details</h3>

            <form method="POST" action="checkout.php">

                <label>Credit Card Number:</label>
                <input type="text" name="card_number"
                       placeholder="4111111111111111" required>
                <br><br>

                <label>Expiry Date (MM/YY):</label>
                <input type="text" name="expiry_date"
                       placeholder="12/30" pattern="(0[1-9]|1[0-2])\/\d{2}"
                       required>
                <br><br>

                <button type="submit" name="place_order">Place Order</button>

            </form>

        <?php endif; ?>

    <?php endif; ?>

</div>
<script src="../assets/click.js"></script>
</body>
</html>