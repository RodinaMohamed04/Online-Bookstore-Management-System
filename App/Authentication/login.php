<?php

session_start();

require_once "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get username and password
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Check empty fields
    if (empty($username) || empty($password)) {

        $message = "Please enter username and password.";

    } else {

        // Search for the username
        $sql = "SELECT user_id, username, password_hash, role
                FROM Users
                WHERE username = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user["password_hash"])) {

                // Create session
                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role"] = $user["role"];

                // Redirect based on role
               /* if ($user["role"] == "Admin") {
                    header("Location: ../admin/dashboard.php");
                    exit();
                } else {
                    header("Location: ../index.php");
                    exit();
                }*/

            } else {

                $message = "Incorrect username or password.";

            }

        } else {

            $message = "Incorrect username or password.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Login to Your Account</h1>

    <?php if (!empty($message)) { ?>
        <p>
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" action="login.php">

        <label>Username:</label>
        <input type="text" name="username" required>
        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</body>
</html>