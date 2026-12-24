<?php

$required_role = "Admin";
require_once __DIR__ . "/../includes/auth_check.php";
require_once __DIR__ . "/../db.php";

$message = "";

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
        $message = "Please enter valid book information and select at least one author.";

    } else {

        // Check if ISBN already exists
        $check = $conn->prepare("
            SELECT book_id FROM books WHERE ISBN = ?
        ");
        $check->bind_param("s", $isbn);
        $check->execute();
        $existing_book = $check->get_result();

        if ($existing_book->num_rows > 0) {
            $message = "This ISBN already exists.";

        } else {

            $conn->begin_transaction();

            try {

                // Insert book
                $stmt = $conn->prepare("
                    INSERT INTO books
                    (ISBN, title, publisher_id, publication_year,
                     selling_price, category, stock_quantity, stock_threshold)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "ssiidsii",
                    $isbn,
                    $title,
                    $publisher_id,
                    $publication_year,
                    $selling_price,
                    $category,
                    $stock_quantity,
                    $stock_threshold
                );

                $stmt->execute();

                $book_id = $conn->insert_id;

                // Link selected authors to the book
                $author_stmt = $conn->prepare("
                    INSERT INTO book_author (book_id, author_id)
                    VALUES (?, ?)
                ");

                foreach ($author_ids as $author_id) {

                    $author_id = (int) $author_id;

                    $author_stmt->bind_param("ii", $book_id, $author_id);
                    $author_stmt->execute();
                }

                $conn->commit();

                header("Location: index.php");
                exit();

            } catch (Exception $e) {

                $conn->rollback();
                $message = "Could not add the book. Please check the information.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Add New Book</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Add New Book</h1>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>ISBN:</label><br>
        <input type="text" name="ISBN" required><br><br>

        <label>Book Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Publisher:</label><br>
        <select name="publisher_id" required>
            <option value="">Select Publisher</option>

            <?php while ($publisher = $publishers->fetch_assoc()): ?>
                <option value="<?php echo $publisher["publisher_id"]; ?>">
                    <?php echo htmlspecialchars($publisher["publisher_name"]); ?>
                </option>
            <?php endwhile; ?>

        </select><br><br>

        <label>Publication Year:</label><br>
        <input type="number" name="publication_year"
               min="1000" max="2100" required><br><br>

        <label>Selling Price:</label><br>
        <input type="number" name="selling_price"
               min="0.01" step="0.01" required><br><br>

        <label>Category:</label><br>
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Science">Science</option>
            <option value="Art">Art</option>
            <option value="Religion">Religion</option>
            <option value="History">History</option>
            <option value="Geography">Geography</option>
        </select><br><br>

        <label>Stock Quantity:</label><br>
        <input type="number" name="stock_quantity"
               min="0" required><br><br>

        <label>Stock Threshold:</label><br>
        <input type="number" name="stock_threshold"
               min="0" required><br><br>

        <label>Authors:</label><br>

        <?php while ($author = $authors->fetch_assoc()): ?>

            <input type="checkbox" name="authors[]"
                   value="<?php echo $author["author_id"]; ?>">

            <?php echo htmlspecialchars($author["author_name"]); ?>

            <br>

        <?php endwhile; ?>

        <br>

        <button type="submit">Add Book</button>

    </form>

    <br>

    <a href="index.php">Back to Books</a>
<script src="../assets/click.js"></script>
</body>
</html>