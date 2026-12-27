<?php

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../db.php";

$user_id = $_SESSION["user_id"];

$message = "";

// Handle profile update
if (isset($_POST["update_profile"])) {

    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $shipping_address = trim($_POST["shipping_address"]);

    // Check empty fields
    if (
        empty($first_name) || empty($last_name) ||
        empty($email) || empty($phone) ||
        empty($shipping_address)
    ) {
        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } elseif (!preg_match("/^[0-9]{11}$/", $phone)) {

        $message = "Phone number must contain exactly 11 digits.";
    } else {

        // Check if email belongs to another user
        $check_sql = "SELECT user_id FROM Users
                      WHERE email = ? AND user_id != ?";

        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $email, $user_id);
        $check_stmt->execute();

        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {

            $message = "This email is already used by another account.";

        } else {

            // Update user information
            $update_sql = "UPDATE Users
                           SET first_name = ?,
                               last_name = ?,
                               email = ?,
                               phone = ?,
                               shipping_address = ?
                           WHERE user_id = ?";

            $update_stmt = $conn->prepare($update_sql);

            $update_stmt->bind_param(
                "sssssi",
                $first_name,
                $last_name,
                $email,
                $phone,
                $shipping_address,
                $user_id
            );

            if ($update_stmt->execute()) {
                $update_stmt->close();
                $_SESSION["success_message"] = "Profile updated successfully!";
                header("Location: ../index.php");
                exit();

            } else {
                $message = "Failed to update profile.";
            }

            $update_stmt->close();
        }

        $check_stmt->close();
    }
}


// Handle password change
if (isset($_POST["change_password"])) {

    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_new_password = $_POST["confirm_new_password"];

    // Get current password hash
    $password_sql = "SELECT password_hash FROM Users
                     WHERE user_id = ?";

    $password_stmt = $conn->prepare($password_sql);
    $password_stmt->bind_param("i", $user_id);
    $password_stmt->execute();

    $password_result = $password_stmt->get_result();
    $user_password = $password_result->fetch_assoc();

    // Verify current password
    if (!password_verify($current_password, $user_password["password_hash"])) {

        $message = "Current password is incorrect.";

    } elseif (empty($new_password) || empty($confirm_new_password)) {

        $message = "Please fill in all password fields.";

    } elseif ($new_password !== $confirm_new_password) {

        $message = "New passwords do not match.";

    } elseif ($new_password === $current_password) {

        $message = "New password must be different from current password.";

    } elseif (strlen($new_password) < 8) {

    $message = "Password must be at least 8 characters.";
    } else {

        // Hash the new password
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

        // Update password in database
        $update_password_sql = "UPDATE Users
                                SET password_hash = ?
                                WHERE user_id = ?";

        $update_password_stmt = $conn->prepare($update_password_sql);

        $update_password_stmt->bind_param(
            "si",
            $new_password_hash,
            $user_id
        );

        if ($update_password_stmt->execute()) {
            $_SESSION["success_message"] = "Password changed successfully!";
            header("Location: ../index.php");
            exit();
        } else {
            $message = "Failed to change password.";
        }

        $update_password_stmt->close();
    }

    $password_stmt->close();
}


// Get current user information
$sql = "SELECT username, first_name, last_name, email,
               phone, shipping_address, role
        FROM Users
        WHERE user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();
if (!$user) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();
}

$stmt->close();

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../assets/style.css">
    <title>My Profile</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>My Profile</h1>

    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>

    <h2>Account Information</h2>

    <p>
        Username:
        <?php echo htmlspecialchars($user["username"]); ?>
    </p>

    <p>
        Role:
        <?php echo htmlspecialchars($user["role"]); ?>
    </p>


    <h2>Edit Profile</h2>

    <form method="POST" action="profile.php">

        <label>First Name:</label>
        <input type="text" name="first_name"
               value="<?php echo htmlspecialchars($user["first_name"]); ?>"
               required>
        <br><br>

        <label>Last Name:</label>
        <input type="text" name="last_name"
               value="<?php echo htmlspecialchars($user["last_name"]); ?>"
               required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($user["email"]); ?>"
               required>
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone"
       value="<?php echo htmlspecialchars($user["phone"]); ?>"
       maxlength="11"
       minlength="11"
       pattern="[0-9]{11}"
       inputmode="numeric"
       required>
        <br><br>

        <label>Shipping Address:</label>
        <textarea name="shipping_address" required><?php
            echo htmlspecialchars($user["shipping_address"]);
        ?></textarea>
        <br><br>

        <button type="submit" name="update_profile">
            Update Profile
        </button>

    </form>


    <hr>

    <h2>Change Password</h2>

    <form method="POST" action="profile.php">

        <label>Current Password:</label>
        <input type="password" name="current_password" required>
        <br><br>

        <label>New Password:</label>
        <input type="password" name="new_password" required>
        <br><br>

        <label>Confirm New Password:</label>
        <input type="password" name="confirm_new_password" required>
        <br><br>

        <button type="submit" name="change_password">
            Change Password
        </button>

    </form>

    <hr>

    <form method="POST" action="logout.php">
    <button type="submit">Logout</button>
    </form>
<script src="../assets/click.js"></script>
</body>
</html>