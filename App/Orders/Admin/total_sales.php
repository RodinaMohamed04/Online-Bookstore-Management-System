
<?php

// only admins can access the reports page
$required_role = "Admin";

// check if the admin is logged in
require_once __DIR__ . "/../../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../../db.php";

// initialize the report values
$total_books = 0;
$total_amount = 0;

$start_date = "";
$end_date = "";
$error = "";

// check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $start_date = $_POST["start_date"] ?? "";
    $end_date = $_POST["end_date"] ?? "";

    // check if the entered dates are valid
    $start_obj = DateTime::createFromFormat('!Y-m-d', $start_date);
    $end_obj = DateTime::createFromFormat('!Y-m-d', $end_date);

    $valid_start = $start_obj && $start_obj->format('Y-m-d') === $start_date;
    $valid_end = $end_obj && $end_obj->format('Y-m-d') === $end_date;

    if (!$valid_start || !$valid_end) {

        $error = "Please enter valid dates.";

    } elseif ($start_date > $end_date) {

        $error = "Start date cannot be after end date.";

    } else {

        // get total books sold and total sales amount
        $sql = "
            SELECT
                COALESCE(SUM(oi.total_quantity), 0) AS total_books,
                COALESCE(SUM(co.total_amount), 0) AS total_amount
            FROM customer_orders co
            LEFT JOIN (
                SELECT order_id, SUM(quantity) AS total_quantity
                FROM order_items
                GROUP BY order_id
            ) oi ON co.order_id = oi.order_id
            WHERE co.payment_status = 'Paid'
            AND DATE(co.order_date) BETWEEN ? AND ?
        ";

        $stmt = $conn->prepare($sql);

        // use the selected dates in the query
        $stmt->bind_param("ss", $start_date, $end_date);

        $stmt->execute();

        $result = $stmt->get_result();
        $report = $result->fetch_assoc();

        // get the report results
        $total_books = $report["total_books"];
        $total_amount = $report["total_amount"];

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../../assets/style.css">
    <title>Total Sales Report</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Total Sales Report</h1>

    <!-- select the date range -->
    <form method="POST">

        <label>Start Date:</label>
        <input type="date" name="start_date"
            value="<?php echo htmlspecialchars($start_date); ?>" required>

        <br><br>

        <label>End Date:</label>
        <input type="date" name="end_date"
            value="<?php echo htmlspecialchars($end_date); ?>" required>

        <br><br>

        <button type="submit">Generate Report</button>

    </form>

    <?php if ($error != ""): ?>

        <p><?php echo htmlspecialchars($error); ?></p>

    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>

        <!-- display the report results -->
        <h2>Report Results</h2>

        <p>Total Books Sold: <?php echo $total_books; ?></p>

        <p>Total Sales Amount: <?php echo number_format($total_amount, 2); ?></p>

    <?php endif; ?>

    <br>

    <a href="../../index.php">Back to Home</a>
<script src="../../assets/click.js"></script>
</body>

</html>
