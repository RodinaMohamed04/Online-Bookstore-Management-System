
<?php

session_start();

// check if the user is logged in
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

        <a href="Orders/Admin/reports.php">Admin Reports</a>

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
