
<?php

// only admins can access the reports page
$required_role = "Admin";

// check if the admin is logged in
require_once __DIR__ . "/../../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../../db.php";

// get all pending publisher orders
$sql = "
    SELECT
        po.publisher_order_id,
        b.ISBN,
        po.quantity,
        po.order_date
    FROM publisher_orders po
    INNER JOIN books b ON po.book_id = b.book_id
    WHERE po.status = 'Pending'
    ORDER BY po.order_date DESC
";

$result = $conn->query($sql);

// check if the query executed successfully
if (!$result) {
    die("Unable to generate the report.");
}

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../../assets/style.css">
    <title>Pending Publisher Orders Report</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Pending Publisher Orders</h1>

    <table border="1" cellpadding="8">

        <tr>
            <th>Publisher Order ID</th>
            <th>ISBN</th>
            <th>Quantity</th>
            <th>Order Date</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo htmlspecialchars($row["publisher_order_id"]); ?></td>
                    <td><?php echo htmlspecialchars($row["ISBN"]); ?></td>
                    <td><?php echo htmlspecialchars($row["quantity"]); ?></td>
                    <td><?php echo htmlspecialchars($row["order_date"]); ?></td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">No pending publisher orders found.</td>
            </tr>

        <?php endif; ?>

    </table>

    <br>
    <a href="../../index.php">Back to Home</a>
<script src="../../assets/click.js"></script>
</body>

</html>
