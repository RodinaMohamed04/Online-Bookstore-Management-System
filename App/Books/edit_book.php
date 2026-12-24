<?php

$required_role = "Admin";
require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../db.php";

$message = "";

// Get book ID from URL
$book_id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($book_id <= 0) {
    die("Invalid book ID.");
}

// Get the selected book
$stmt = $conn->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();

$book_result = $stmt->get_result();

if ($book_result->num_rows == 0) {
    die("Book not found.");
}

$book = $book_result->fetch_assoc();

// Get publishers
$publishers = $conn->query("
    SELECT publisher_id, publisher_name
    FROM publisher
    ORDER BY publisher_name
");

// Get authors
$authors = $conn->query("
    SELECT author_id, author_name
    FROM author
    ORDER BY author_name
");

// Get authors already assigned to this book
$selected_authors = [];

$author_query = $conn->prepare("
    SELECT author_id
    FROM book_author
    WHERE book_id = ?
");

$author_query->bind_param("i", $book_id);
$author_query->execute();

$author_result = $author_query->get_result();

while ($row = $author_result->fetch_assoc()) {
    $selected_authors[] = $row["author_id"];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $isbn = trim($_POST["ISBN"]);
    $title = trim($_POST["title"]);
    $publisher_id = (int) $_POST["publisher_id"];
    $publication_year = (int) $_POST["publication_year"];
    $selling_price = (float) $_POST["selling_price"];
    $category = $_POST["category"];
    $stock_quantity = (int) $_POST["stock_quantity"];
    $stock_threshold = (int) $_POST["stock_threshold"];
    $author_ids = $_POST["authors"] ?? [];

    $valid_categories = [
        "Science", "Art", "Religion", "History", "Geography"
    ];

    if (
        $isbn == "" || $title == "" ||
        $publisher_id <= 0 ||
        $publication_year < 1000 || $publication_year > 2100 ||
        $selling_price <= 0 ||
        !in_array($category, $valid_categories) ||
        $stock_quantity < 0 ||
        $stock_threshold < 0 ||
        empty($author_ids)
    ) {
        $message = "Please enter valid information and select at least one author.";

    } else {

        // Check whether another book uses the same ISBN
        $check = $conn->prepare("
            SELECT book_id
            FROM books
            WHERE ISBN = ? AND book_id != ?
        ");

        $check->bind_param("si", $isbn, $book_id);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {

            $message = "This ISBN is already used by another book.";

        } else {

            $conn->begin_transaction();

            try {

                // Update book information
                $update = $conn->prepare("
                    UPDATE books
                    SET ISBN = ?,
                        title = ?,
                        publisher_id = ?,
                        publication_year = ?,
                        selling_price = ?,
                        category = ?,
                        stock_quantity = ?,
                        stock_threshold = ?
                    WHERE book_id = ?
                ");

                if (!$update) {
                    throw new Exception($conn->error);
                }

                $update->bind_param(
                    "ssiidsiii",
                    $isbn,
                    $title,
                    $publisher_id,
                    $publication_year,
                    $selling_price,
                    $category,
                    $stock_quantity,
                    $stock_threshold,
                    $book_id
                );

                if (!$update->execute()) {
                    throw new Exception($update->error);
                }

                // Remove the old author relationships
                $delete_authors = $conn->prepare("
                    DELETE FROM book_author
                    WHERE book_id = ?
                ");

                if (!$delete_authors) {
                    throw new Exception($conn->error);
                }

                $delete_authors->bind_param("i", $book_id);

                if (!$delete_authors->execute()) {
                    throw new Exception($delete_authors->error);
                }

                // Insert the updated author relationships
                $insert_author = $conn->prepare("
                    INSERT INTO book_author (book_id, author_id)
                    VALUES (?, ?)
                ");

                if (!$insert_author) {
                    throw new Exception($conn->error);
                }

                foreach ($author_ids as $author_id) {

                    $author_id = (int) $author_id;

                    $insert_author->bind_param(
                        "ii",
                        $book_id,
                        $author_id
                    );

                    if (!$insert_author->execute()) {
                        throw new Exception($insert_author->error);
                    }
                }

                $conn->commit();

                header("Location: index.php");
                exit();

            } catch (Exception $e) {

                $conn->rollback();
                $message = "Could not update the book. Please check the information.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Edit Book</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Edit Book</h1>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>ISBN:</label><br>
        <input type="text" name="ISBN"
               value="<?php echo htmlspecialchars($book["ISBN"]); ?>"
               required><br><br>

        <label>Book Title:</label><br>
        <input type="text" name="title"
               value="<?php echo htmlspecialchars($book["title"]); ?>"
               required><br><br>

        <label>Publisher:</label><br>
        <select name="publisher_id" required>

            <?php while ($publisher = $publishers->fetch_assoc()): ?>

                <option
                    value="<?php echo $publisher["publisher_id"]; ?>"
                    <?php if ($publisher["publisher_id"] == $book["publisher_id"]) echo "selected"; ?>
                >
                    <?php echo htmlspecialchars($publisher["publisher_name"]); ?>
                </option>

            <?php endwhile; ?>

        </select><br><br>

        <label>Publication Year:</label><br>
        <input type="number" name="publication_year"
               min="1000" max="2100"
               value="<?php echo $book["publication_year"]; ?>"
               required><br><br>

        <label>Selling Price:</label><br>
        <input type="number" name="selling_price"
               min="0.01" step="0.01"
               value="<?php echo $book["selling_price"]; ?>"
               required><br><br>

        <label>Category:</label><br>
        <select name="category" required>

            <?php
            $categories = [
                "Science", "Art", "Religion", "History", "Geography"
            ];
            ?>

            <?php foreach ($categories as $category): ?>

                <option
                    value="<?php echo $category; ?>"
                    <?php if ($category == $book["category"]) echo "selected"; ?>
                >
                    <?php echo $category; ?>
                </option>

            <?php endforeach; ?>

        </select><br><br>

        <label>Stock Quantity:</label><br>
        <input type="number" name="stock_quantity"
               min="0"
               value="<?php echo $book["stock_quantity"]; ?>"
               required><br><br>

        <label>Stock Threshold:</label><br>
        <input type="number" name="stock_threshold"
               min="0"
               value="<?php echo $book["stock_threshold"]; ?>"
               required><br><br>

        <label>Authors:</label><br>

        <?php while ($author = $authors->fetch_assoc()): ?>

            <input
                type="checkbox"
                name="authors[]"
                value="<?php echo $author["author_id"]; ?>"
                <?php if (in_array($author["author_id"], $selected_authors)) echo "checked"; ?>
            >

            <?php echo htmlspecialchars($author["author_name"]); ?>

            <br>

        <?php endwhile; ?>

        <br>

        <button type="submit">Save Changes</button>

    </form>

    <br>

    <a href="index.php">Back to Books</a>
<script src="../assets/click.js"></script>
</body>
</html>
