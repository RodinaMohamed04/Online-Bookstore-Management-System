<?php

require_once "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get data from the form
    $username = trim($_POST["username"]);
    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $shipping_address = trim($_POST["shipping_address"]);

    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Check that all fields are filled
    if (
        empty($username) || empty($first_name) ||
        empty($last_name) || empty($email) ||
        empty($phone) || empty($shipping_address) ||
        empty($password) || empty($confirm_password)
    ) {
        $message = "Please fill in all fields.";
    }

    // Check email format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    }

    // Check phone number
    elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
        $message = "Phone number must contain exactly 11 digits.";
    }

    // Check password confirmation
    elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    }

    elseif (strlen($password) < 8) {
    $message = "Password must be at least 8 characters.";
    }

    else {

        // Check if username or email already exists
        $check_sql = "SELECT user_id FROM Users
                      WHERE username = ? OR email = ?";

        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();

        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {

            $message = "Username or email already exists.";

        } else {

            // Hash the password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new customer
            $insert_sql = "INSERT INTO Users
                (username, password_hash, first_name, last_name,
                 email, phone, shipping_address, role)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Customer')";

            $insert_stmt = $conn->prepare($insert_sql);

            $insert_stmt->bind_param(
                "sssssss",
                $username,
                $password_hash,
                $first_name,
                $last_name,
                $email,
                $phone,
                $shipping_address
            );

            if ($insert_stmt->execute()) {
                $message = "Registration succeeded. You can now login.";
            } else {
                $message = "Registration failed. Please try again.";
            }

            $insert_stmt->close();
        }

        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Customer Registration</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Create an Account</h1>

    <?php if (!empty($message)) { ?>
        <p>
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" action="register.php" onsubmit="return validateRegistration()">

        <label>Username:</label>
        <input type="text" name="username" id="username" required>
        <br><br>

        <label>First Name:</label>
        <input type="text" name="first_name" id="first_name" required>
        <br><br>

        <label>Last Name:</label>
        <input type="text" name="last_name" id="last_name" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" id="email" required>
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" id="phone"
        maxlength="11"
        minlength="11"
        pattern="[0-9]{11}"
        inputmode="numeric"
        required>
        <br><br>

        <label>Shipping Address:</label>
        <textarea name="shipping_address" id="shipping_address" required></textarea>
        <br><br>

        <label>Password:</label>
        <input type="password" name="password" id="password" required>
        <br><br>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password"
               id="confirm_password" required>
        <br><br>

        <button type="submit">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login here</a>
    </p>
<script src="../assets/validations.js"></script>
<script src="../assets/click.js"></script>
</body>
</html>