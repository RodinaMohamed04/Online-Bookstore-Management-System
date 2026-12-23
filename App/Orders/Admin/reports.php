
<?php

session_start();

// check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../../Authentication/login.php");
    exit();
}

// only Admin can access this page
if ($_SESSION["role"] !== "Admin") {
    header("Location: ../../index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Reports</title>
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

</body>
</html>
