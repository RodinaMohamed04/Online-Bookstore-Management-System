
<?php

// same prev steps
// only customers can access the books page
$required_role = "Customer";

// check if the customer is logged in
require_once __DIR__ . "/../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../db.php";

// get all books from the database
$sql = "
    SELECT ISBN, title, selling_price, stock_quantity
    FROM books
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Browse Books</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Available Books</h1>

    <!-- display a message if there are no books -->
    <?php if ($result->num_rows == 0): ?>

        <p>No books are available.</p>

    <?php else: ?>

        <!-- display all books in a table -->
        <table border="1" cellpadding="10">

            <tr>
                <th>Book</th>
                <th>ISBN</th>
                <th>Price</th>
                <th>Available Stock</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>

            <?php while ($book = $result->fetch_assoc()): ?>

                <tr>

                    <!-- display book title -->
                    <td>
                        <?php echo htmlspecialchars($book["title"]); ?>
                    </td>

                    <!-- display book ISBN -->
                    <td>
                        <?php echo htmlspecialchars($book["ISBN"]); ?>
                    </td>

                    <!-- display book price -->
                    <td>
                        <?php echo number_format($book["selling_price"], 2); ?>
                    </td>

                    <!-- display available stock -->
                    <td>
                        <?php echo htmlspecialchars($book["stock_quantity"]); ?>
                    </td>

                    <td>

                        <?php if ($book["stock_quantity"] > 0): ?>

                            <!-- form to add the book to the cart -->
                            <form action="../Cart/add_to_cart.php" method="POST">

                                <input
                                    type="hidden"
                                    name="ISBN"
                                    value="<?php echo htmlspecialchars($book["ISBN"]); ?>"
                                >

                                <input
                                    type="number"
                                    name="quantity"
                                    min="1"
                                    max="<?php echo $book["stock_quantity"]; ?>"
                                    value="1"
                                    required
                                >

                                <button type="submit">Add to Cart</button>

                            </form>

                        <?php else: ?>

                            <p>Out of Stock</p>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?php if ($book["stock_quantity"] > 0): ?>
                            Available
                        <?php else: ?>
                            Not Available
                        <?php endif; ?>
                    </td>

                </tr>

            <?php endwhile; ?>

        </table>

    <?php endif; ?>

    <br>

    <!-- link to the shopping cart -->
    <a href="../Cart/view_cart.php">My Shopping Cart</a>

    <br><br>

    <!-- link back to the home page -->
    <a href="../index.php">Back to Home</a>

</body>
</html>
