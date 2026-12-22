<?php

session_start();

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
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
        <a href="admin/dashboard.php">Admin Dashboard</a>

    <?php } else { ?>

        <h3>Customer Menu</h3>
        <a href="books/index.php">Browse Books</a>
        <br>

        <a href="cart/index.php">My Cart</a>

    <?php } ?>

    <br><br>

    <a href="auth/profile.php">My Profile</a>
    <br>

    <a href="auth/logout.php">Logout</a>

</body>
</html>