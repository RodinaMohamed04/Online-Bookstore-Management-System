<?php
$required_role = "Customer";
require_once "../includes/auth_check.php";
require_once "../db.php";


$user_id = $_SESSION["user_id"];

// Retrieve customer orders and their items
$sql = "
    SELECT
        co.order_id,
        co.order_date,
        co.total_amount,
        co.payment_status,
        oi.order_item_id,
        oi.quantity,
        oi.unit_price,
        b.title,
        b.ISBN
    FROM Customer_Orders co
    LEFT JOIN Order_Items oi
        ON co.order_id = oi.order_id
    LEFT JOIN books b
        ON oi.book_id = b.book_id
    WHERE co.user_id = ?
    ORDER BY co.order_date DESC, co.order_id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$orders = [];

while ($row = $result->fetch_assoc()) {

    $order_id = $row["order_id"];

    // Create the order entry once
    if (!isset($orders[$order_id])) {
        $orders[$order_id] = [
            "order_id" => $order_id,
            "order_date" => $row["order_date"],
            "total_amount" => $row["total_amount"],
            "payment_status" => $row["payment_status"],
            "items" => []
        ];
    }

    // Add order item if it exists
    if ($row["order_item_id"] !== null) {
        $orders[$order_id]["items"][] = [
            "title" => $row["title"],
            "ISBN" => $row["ISBN"],
            "quantity" => $row["quantity"],
            "unit_price" => $row["unit_price"]
        ];
    }
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Order History</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

    <h1>My Order History</h1>

    <?php if (empty($orders)): ?>

        <p>You have not placed any orders yet.</p>

    <?php else: ?>

        <?php foreach ($orders as $order): ?>

            <div class="order-card">

                <h3>Order #<?= htmlspecialchars($order["order_id"]) ?></h3>

                <p>
                    Date: <?= htmlspecialchars($order["order_date"]) ?>
                    &nbsp;|&nbsp;
                    Status: <span class="stamp <?= strtolower($order["payment_status"]) ?>"><?= htmlspecialchars($order["payment_status"]) ?></span>
                </p>

                <?php if (empty($order["items"])): ?>

                    <p>No items found for this order.</p>

                <?php else: ?>

                    <table border="1" cellpadding="8">
                        <tr>
                            <th>Book</th>
                            <th>ISBN</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Line Total</th>
                        </tr>

                        <?php foreach ($order["items"] as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item["title"]) ?></td>
                                <td><?= htmlspecialchars($item["ISBN"]) ?></td>
                                <td><?= htmlspecialchars($item["quantity"]) ?></td>
                                <td><?= number_format($item["unit_price"], 2) ?></td>
                                <td>
                                    <?= number_format($item["unit_price"] * $item["quantity"], 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>

                <?php endif; ?>

                <?php
                $subtotal = 0;
                foreach ($order["items"] as $line) {
                    $subtotal += $line["unit_price"] * $line["quantity"];
                }
                $saved = round($subtotal - $order["total_amount"], 2);
                ?>

                <?php if ($saved > 0): ?>
                    <p class="discount-banner">Christmas discount (10%): -<?= number_format($saved, 2) ?></p>
                <?php endif; ?>

                <h4>Order Total: <?= number_format($order["total_amount"], 2) ?></h4>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <br>
    <a href="../index.php">Back to Home</a>

</div>
<script src="../assets/click.js"></script>
</body>
</html>