
<?php

// only admins can access the reports page
$required_role = "Admin";

// check if the admin is logged in
require_once __DIR__ . "/../../includes/auth_check.php";

// connect to the database
require_once __DIR__ . "/../../db.php";

// get the top 5 customers in the last 3 months
$sql = "
    SELECT
        u.user_id,
        u.username,
        u.first_name,
        u.last_name,
        COALESCE(SUM(co.total_amount), 0) AS total_spent
    FROM users u
    INNER JOIN customer_orders co ON u.user_id = co.user_id
    WHERE co.payment_status = 'Paid' AND u.role = 'Customer'
    AND co.order_date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
    AND co.order_date <= NOW()
    GROUP BY u.user_id, u.username, u.first_name, u.last_name
    ORDER BY total_spent DESC
    LIMIT 5
";

$result = $conn->query($sql);

// check if the query executed successfully
if (!$result) {
    die("Unable to generate the report.");
}

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="../../assets/style.css">
    <title>Top 5 Customers Report</title>
    <meta charset="UTF-8">
</head>

<body>

    <h1>Top 5 Customers in the Last 3 Months</h1>

    <table border="1" cellpadding="8">

        <tr>
            <th>Customer ID</th>
            <th>Username</th>
            <th>Customer Name</th>
            <th>Total Purchase Amount</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo htmlspecialchars($row["user_id"]); ?></td>
                    <td><?php echo htmlspecialchars($row["username"]); ?></td>
                    <td>
                        <?php
                        echo htmlspecialchars($row["first_name"] . " " . $row["last_name"]);
                        ?>
                    </td>
                    <td><?php echo number_format($row["total_spent"], 2); ?></td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">No customer purchases found in the last 3 months.</td>
            </tr>

        <?php endif; ?>

    </table>

    <br>
    <a href="../../index.php">Back to Home</a>
<script src="../../assets/click.js"></script>
</body>

</html>
