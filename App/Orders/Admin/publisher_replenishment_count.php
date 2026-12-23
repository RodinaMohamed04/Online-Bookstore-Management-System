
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

// initialize the selected book
$selected_book = "";

// initialize the report result
$order_count = null;

// check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $selected_book = $_POST["book_id"];

    // count publisher replenishment orders for the selected book
    $sql = "
        SELECT COUNT(*) AS total_orders
        FROM publisher_orders
        WHERE book_id = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $selected_book);
    $stmt->execute();

    $result = $stmt->get_result();
    $report = $result->fetch_assoc();

    $order_count = $report["total_orders"];

    $stmt->close();
}

?>

<!DOCTYPE html>
<html>

<head>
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

            <?php while ($book = $books_result->fetch_assoc()): ?>

                <option value="<?php echo $book["book_id"]; ?>"
                    <?php if ($selected_book == $book["book_id"]) echo "selected"; ?>>

                    <?php echo htmlspecialchars($book["title"]); ?>

                </option>

            <?php endwhile; ?>

        </select>

        <br><br>

        <button type="submit">Generate Report</button>

    </form>

    <?php if ($order_count !== null): ?>

        <h2>Report Results</h2>

        <p>Total Publisher Replenishment Orders:
            <?php echo $order_count; ?>
        </p>

    <?php endif; ?>

    <br>
    <a href="../../index.php">Back to Home</a>

</body>

</html>
