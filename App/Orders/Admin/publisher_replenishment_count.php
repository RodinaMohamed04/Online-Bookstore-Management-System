
<?php

// only admins can access the reports page
$required_role = "Admin";

// check if the admin is logged in
require_once __DIR__ . "/../../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../../db.php";

// get all available books
$books_sql = "SELECT book_id, title FROM books ORDER BY title";
$books_result = $conn->query($books_sql);

if (!$books_result) {
    die("Unable to load books.");
}

// initialize the selected book
$selected_book = "";

// initialize the report result
$order_count = null;
$error = "";

// check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $selected_book = $_POST["book_id"] ?? "";

    // check that the selected book ID is valid
    $valid_book = false;

    if (ctype_digit((string)$selected_book) && (int)$selected_book > 0) {

        $check_sql = "SELECT book_id FROM books WHERE book_id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $selected_book);
        $check_stmt->execute();

        $check_result = $check_stmt->get_result();
        $valid_book = $check_result->num_rows > 0;

        $check_stmt->close();
    }

    if (!$valid_book) {

        $error = "Please select a valid book.";

    } else {

        // count publisher replenishment orders for the selected book
        $sql = "
            SELECT COUNT(*) AS total_orders
            FROM publisher_orders
            WHERE book_id = ?
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("Unable to prepare the report.");
        }

        $stmt->bind_param("i", $selected_book);
        $stmt->execute();

        $result = $stmt->get_result();
        $report = $result->fetch_assoc();

        $order_count = $report["total_orders"];

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../../assets/style.css">
    <title>Publisher Replenishment Orders Report</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Publisher Replenishment Orders Count</h1>

    <!-- select a book -->
    <form method="POST">

        <label>Select Book:</label>

        <select name="book_id" required>

            <option value="">Choose a book</option>

            <?php
            // reset the books result to display all books
            $books_result->data_seek(0);

            while ($book = $books_result->fetch_assoc()):
            ?>

                <option value="<?php echo htmlspecialchars($book["book_id"]); ?>"
                    <?php if ($selected_book == $book["book_id"]) echo "selected"; ?>>

                    <?php echo htmlspecialchars($book["title"]); ?>

                </option>

            <?php endwhile; ?>

        </select>

        <br><br>

        <button type="submit">Generate Report</button>

    </form>

    <?php if ($error != ""): ?>

        <p><?php echo htmlspecialchars($error); ?></p>

    <?php endif; ?>

    <?php if ($order_count !== null): ?>

        <h2>Report Results</h2>

        <p>Total Publisher Replenishment Orders:
            <?php echo htmlspecialchars($order_count); ?>
        </p>

    <?php endif; ?>

    <br>
    <a href="../../index.php">Back to Home</a>
<script src="../../assets/click.js"></script>
</body>

</html>
