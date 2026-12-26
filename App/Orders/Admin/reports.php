<?php
// same as auth_check.php
$required_role = "Admin";

require_once __DIR__ . "/../../includes/auth_check.php";

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../../assets/style.css">
    <title>Admin Reports</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Admin Reports</h1>

    <p>Choose a report:</p>

    <a href="total_sales.php">Total Sales Report</a>
    <br><br>

    <a href="top_customers.php">Top 5 Customers Report</a>
    <br><br>

    <a href="top_books_category.php">Top 3 Selling Books Report</a>
    <br><br>

    <a href="publisher_replenishment_count.php">Publisher Replenishment Orders Count</a>
    <br><br>

    <a href="pending_publisher_orders.php">Pending Publisher Orders</a>

    <br><br>

    <a href="../../index.php">Back to Home</a>
<script src="../../assets/click.js"></script>
</body>
</html>
