
<?php
$required_role = "Admin";
require_once "../includes/auth_check.php";
require_once "../db.php";

// Update publisher order status
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["confirm_order"])) {
    $publisher_order_id = (int) $_POST["publisher_order_id"];

    $stmt = $conn->prepare("
        UPDATE Publisher_Orders
        SET status = 'Confirmed'
        WHERE publisher_order_id = ? AND status = 'Pending'
    ");

    $stmt->bind_param("i", $publisher_order_id);
    $stmt->execute();
    $stmt->close();

    header("Location: publisher_orders.php");
    exit();
}

// Get all publisher orders
$sql = "
    SELECT
        po.publisher_order_id,
        b.title,
        p.publisher_name,
        po.quantity,
        po.order_date,
        po.status
    FROM Publisher_Orders po
    JOIN books b ON po.book_id = b.book_id
    JOIN publisher p ON po.publisher_id = p.publisher_id
    ORDER BY po.order_date DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Publisher Orders</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <h1>Publisher Orders</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>Order ID</th>
            <th>Book</th>
            <th>Publisher</th>
            <th>Quantity</th>
            <th>Order Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($order = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($order["publisher_order_id"]) ?></td>
                <td><?= htmlspecialchars($order["title"]) ?></td>
                <td><?= htmlspecialchars($order["publisher_name"]) ?></td>
                <td><?= htmlspecialchars($order["quantity"]) ?></td>
                <td><?= htmlspecialchars($order["order_date"]) ?></td>
                <td><span class="stamp <?= strtolower($order["status"]) ?>"><?= htmlspecialchars($order["status"]) ?></span></td>
                <td>
                    <?php if ($order["status"] === "Pending"): ?>
                        <form method="POST">
                            <input type="hidden" name="publisher_order_id"
                                   value="<?= $order["publisher_order_id"] ?>">
                            <button type="submit" name="confirm_order">
                                Confirm
                            </button>
                        </form>
                    <?php else: ?>
                        Confirmed
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="../index.php">Back to Home</a>
<script src="../assets/click.js"></script>
</body>
</html>
