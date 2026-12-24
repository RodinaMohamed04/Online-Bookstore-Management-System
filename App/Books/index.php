<?php

require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../db.php";

$role = $_SESSION["role"];

$search = trim($_GET["search"] ?? "");
$search_by = $_GET["search_by"] ?? "all";

// Allowed search fields
$allowed_fields = ["all", "ISBN", "title", "category", "author", "publisher"];

if (!in_array($search_by, $allowed_fields, true)) {
    $search_by = "all";
}

// Main query
$sql = "
    SELECT
        b.book_id,
        b.ISBN,
        b.title,
        b.publication_year,
        b.selling_price,
        b.category,
        b.stock_quantity,
        b.stock_threshold,
        p.publisher_name,
        GROUP_CONCAT(DISTINCT a.author_name SEPARATOR ', ') AS authors
    FROM books b
    JOIN publisher p ON b.publisher_id = p.publisher_id
    LEFT JOIN book_author ba ON b.book_id = ba.book_id
    LEFT JOIN author a ON ba.author_id = a.author_id
";

$params = [];
$types = "";

if ($search !== "") {

    if ($search_by === "ISBN") {
        $sql .= " WHERE b.ISBN LIKE ?";
        $params[] = "%$search%";
        $types .= "s";

    } elseif ($search_by === "title") {
        $sql .= " WHERE b.title LIKE ?";
        $params[] = "%$search%";
        $types .= "s";

    } elseif ($search_by === "category") {
        $sql .= " WHERE b.category = ?";
        $params[] = $search;
        $types .= "s";

    } elseif ($search_by === "author") {
        $sql .= " WHERE a.author_name LIKE ?";
        $params[] = "%$search%";
        $types .= "s";

    } elseif ($search_by === "publisher") {
        $sql .= " WHERE p.publisher_name LIKE ?";
        $params[] = "%$search%";
        $types .= "s";

    } else {
        $sql .= "
            WHERE b.ISBN LIKE ?
               OR b.title LIKE ?
               OR b.category LIKE ?
               OR a.author_name LIKE ?
               OR p.publisher_name LIKE ?
        ";

        for ($i = 0; $i < 5; $i++) {
            $params[] = "%$search%";
            $types .= "s";
        }
    }
}

$sql .= "
    GROUP BY b.book_id
    ORDER BY b.title
";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Browse Books</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <h1>Books</h1>

    <?php if ($role === "Admin"): ?>

        <p>
            <a href="add_book.php">Add New Book</a>
        </p>

    <?php endif; ?>

    <h2>Search Books</h2>

    <form method="GET" action="index.php">

        <input
            type="text"
            name="search"
            placeholder="Enter search value"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="search_by">

            <option value="all" <?php if ($search_by === "all") echo "selected"; ?>>
                All Fields
            </option>

            <option value="ISBN" <?php if ($search_by === "ISBN") echo "selected"; ?>>
                ISBN
            </option>

            <option value="title" <?php if ($search_by === "title") echo "selected"; ?>>
                Title
            </option>

            <option value="category" <?php if ($search_by === "category") echo "selected"; ?>>
                Category
            </option>

            <option value="author" <?php if ($search_by === "author") echo "selected"; ?>>
                Author
            </option>

            <option value="publisher" <?php if ($search_by === "publisher") echo "selected"; ?>>
                Publisher
            </option>

        </select>

        <button type="submit">Search</button>

        <a href="index.php">Clear</a>

    </form>

    <br>

    <?php if ($result->num_rows === 0): ?>

        <p>No books found.</p>

    <?php else: ?>

        <table border="1" cellpadding="10">

            <tr>
                <th>Title</th>
                <th>ISBN</th>
                <th>Author(s)</th>
                <th>Publisher</th>
                <th>Year</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Availability</th>

                <?php if ($role === "Customer"): ?>
                    <th>Cart</th>
                <?php endif; ?>

                <?php if ($role === "Admin"): ?>
                    <th>Action</th>
                <?php endif; ?>
            </tr>

            <?php while ($book = $result->fetch_assoc()): ?>

                <tr>

                    <td><?php echo htmlspecialchars($book["title"]); ?></td>

                    <td><?php echo htmlspecialchars($book["ISBN"]); ?></td>

                    <td><?php echo htmlspecialchars($book["authors"] ?? "Not specified"); ?></td>

                    <td><?php echo htmlspecialchars($book["publisher_name"]); ?></td>

                    <td><?php echo htmlspecialchars($book["publication_year"]); ?></td>

                    <td><?php echo htmlspecialchars($book["category"]); ?></td>

                    <td><?php echo number_format($book["selling_price"], 2); ?></td>

                    <td><?php echo htmlspecialchars($book["stock_quantity"]); ?></td>

                    <td>
                        <?php if ($book["stock_quantity"] > 0): ?>
                            Available
                        <?php else: ?>
                            Out of Stock
                        <?php endif; ?>
                    </td>

                    <?php if ($role === "Customer"): ?>

                        <td>

                            <?php if ($book["stock_quantity"] > 0): ?>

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

                                Not Available

                            <?php endif; ?>

                        </td>

                    <?php endif; ?>

                    <?php if ($role === "Admin"): ?>

                        <td>
                            <a href="edit_book.php?id=<?php echo $book["book_id"]; ?>">
                                Edit Book
                            </a>
                        </td>

                    <?php endif; ?>

                </tr>

            <?php endwhile; ?>

        </table>

    <?php endif; ?>

    <br>

    <?php if ($role === "Customer"): ?>
        <a href="../Cart/view_cart.php">My Shopping Cart</a>
        <br><br>
    <?php endif; ?>

    <a href="../index.php">Back to Home</a>
<script src="../assets/click.js"></script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
