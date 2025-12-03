<!-- view_order_details.php (Customer) -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link rel="stylesheet" href="../css/view_order_details.css">
</head>
<body>

<header>
    <h1>Order Details</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="view_orders.php">My Orders</a></li>
            <li><a href="view_orders.php">Order Details</a></li>
        </ul>
    </nav>
</header>

<main>
    <h2>Order Details</h2>

    <?php
    include '../includes/database.php';

    $order_id = $_GET['order_id'];
    $sql = "SELECT order_items.*, products.product_name, products.price 
            FROM order_items
            JOIN products ON order_items.product_id = products.product_id
            WHERE order_items.order_id = $order_id";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo "<div class='order-item'>";
        echo "<h3>" . $row['product_name'] . "</h3>";
        echo "<p>Quantity: " . $row['quantity'] . "</p>";
        echo "<p>Price: $" . number_format($row['price'], 2) . "</p>";
        echo "<p>Total: $" . number_format($row['quantity'] * $row['price'], 2) . "</p>";
        echo "</div>";
    }
    ?>

</main>

<footer>
    <p>&copy; 2025 Your Company. All rights reserved.</p>
</footer>

</body>
</html>
