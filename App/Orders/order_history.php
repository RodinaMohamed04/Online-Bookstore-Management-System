
<?php
$required_role = "Customer";
require_once "../includes/auth_check.php";
require_once "../db.php";

$user_id = $_SESSION["user_id"];

// Retrieve customer orders and their items
$sql = "
    SELECT
        co.order_id,
        co.order_date,
        co.total_amount,
        co.payment_status,
        oi.order_item_id,
        oi.quantity,
        oi.unit_price,
        b.title,
        b.ISBN
    FROM Customer_Orders co
    LEFT JOIN Order_Items oi
        ON co.order_id = oi.order_id
    LEFT JOIN books b
        ON oi.book_id = b.book_id
    WHERE co.user_id = ?
    ORDER BY co.order_date DESC, co.order_id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$orders = [];

while ($row = $result->fetch_assoc()) {

    $order_id = $row["order_id"];

    // Create the order entry once
    if (!isset($orders[$order_id])) {
        $orders[$order_id] = [
            "order_id" => $order_id,
            "order_date" => $row["order_date"],
            "total_amount" => $row["total_amount"],
            "payment_status" => $row["payment_status"],
            "items" => []
        ];
    }

    // Add order item if it exists
    if ($row["order_item_id"] !== null) {
        $orders[$order_id]["items"][] = [
            "title" => $row["title"],
            "ISBN" => $row["ISBN"],
            "quantity" => $row["quantity"],
            "unit_price" => $row["unit_price"]
        ];
    }
}

$stmt->close();
?>
