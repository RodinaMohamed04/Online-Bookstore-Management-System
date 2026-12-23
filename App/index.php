<?php

session_start();

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: Authentication/login.php");
    exit();
}
$username = $_SESSION["username"];
$role = $_SESSION["role"];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Maktabat Handasa</title>
</head>

<body>

    <h1>Welcome to Maktabat Handasa</h1>

    <h2>Hello, <?php echo htmlspecialchars($username); ?>!</h2>

    <p>Your role: <?php echo htmlspecialchars($role); ?></p>

    <?php if ($role == "Admin") { ?>

    <h3>Admin Menu</h3>

    <a href="Orders/Admin/total_sales.php">Total Sales Report</a>
    <br>

    <a href="Orders/Admin/top_customers.php">Top 5 Customers Report</a>
    <br>

    <a href="Orders/Admin/top_books_category.php">Top 3 Selling Books Report</a>
    <br>

    <a href="Orders/Admin/publisher_replenishment_count.php">Publisher Replenishment Orders Count</a>
    <br>

    <a href="Orders/Admin/pending_publisher_orders.php">Pending Publisher Orders</a>

<?php } else { ?>

        <h3>Customer Menu</h3>
       <a href="Books/index.php">Browse Books</a>
       <br>

       <a href="Cart/view_cart.php">My Cart</a>

    <?php } ?>

    <br><br>

    <a href="Authentication/profile.php">My Profile</a>
    <br>

    <a href="Authentication/logout.php">Logout</a>

</body>
</html>