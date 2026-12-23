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
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <div class="container">

        <h1>Welcome to Maktabat Handasa</h1>

        <h2>
            Hello, <?php echo htmlspecialchars($username); ?>!
        </h2>

        <p>
            Role:
            <?php echo htmlspecialchars($role); ?>
        </p>

        <?php if ($role === "Admin") { ?>

            <h3>Admin Dashboard</h3>

            <a href="Books/index.php">Manage / Browse Books</a>

            <a href="Orders/publisher_orders.php">
                Publisher Orders
            </a>

            <a href="Orders/Admin/reports.php">
                Admin Reports
            </a>

        <?php } else { ?>

            <h3>Customer Dashboard</h3>

            <a href="Books/index.php">Browse Books</a>

            <a href="Cart/view_cart.php">My Cart</a>

            <a href="Orders/order_history.php">
                My Order History
            </a>

        <?php } ?>

        <a href="Authentication/profile.php">My Profile</a>

        <form method="POST" action="Authentication/logout.php">
            <button type="submit">Logout</button>
        </form>

    </div>

</body>
</html>
