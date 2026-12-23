
<?php

// only admins can access the reports page
$required_role = "Admin";

// check if the admin is logged in
require_once __DIR__ . "/../../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../../db.php";

// get all available categories
$categories_sql = "SELECT DISTINCT category FROM books ORDER BY category";
$categories_result = $conn->query($categories_sql);

// initialize the selected category
$selected_category = "";

// initialize the report result
$result = null;

// check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $selected_category = $_POST["category"];

    // get the top 3 selling books in the selected category
    $sql = "
        SELECT
            b.book_id,
            b.title,
            b.category,
            SUM(oi.quantity) AS total_sold
        FROM books b
        INNER JOIN order_items oi ON b.book_id = oi.book_id
        INNER JOIN customer_orders co ON oi.order_id = co.order_id
        WHERE b.category = ?
        AND co.payment_status = 'Paid'
        GROUP BY b.book_id, b.title, b.category
        ORDER BY total_sold DESC
        LIMIT 3
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selected_category);
    $stmt->execute();

    $result = $stmt->get_result();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Top 3 Selling Books Report</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Top 3 Selling Books in a Selected Category</h1>

    <!-- select a category -->
    <form method="POST">

        <label>Select Category:</label>

        <select name="category" required>

            <option value="">Choose a category</option>

            <?php while ($category = $categories_result->fetch_assoc()): ?>

                <option value="<?php echo htmlspecialchars($category["category"]); ?>"
                    <?php if ($selected_category == $category["category"]) echo "selected"; ?>>

                    <?php echo htmlspecialchars($category["category"]); ?>

                </option>

            <?php endwhile; ?>

        </select>

        <br><br>

        <button type="submit">Generate Report</button>

    </form>

    <?php if ($result !== null): ?>

        <h2>Report Results</h2>

        <table border="1" cellpadding="8">

            <tr>
                <th>Book ID</th>
                <th>Book Title</th>
                <th>Category</th>
                <th>Total Copies Sold</th>
            </tr>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($row["book_id"]); ?></td>
                        <td><?php echo htmlspecialchars($row["title"]); ?></td>
                        <td><?php echo htmlspecialchars($row["category"]); ?></td>
                        <td><?php echo htmlspecialchars($row["total_sold"]); ?></td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4">No sales found in this category.</td>
                </tr>

            <?php endif; ?>

        </table>

    <?php endif; ?>

    <br>
    <a href="../../index.php">Back to Home</a>

</body>

</html>
