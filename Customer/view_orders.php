<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders</title>
    <link rel="stylesheet" href="../css/view_orders.css">
</head>
<body>

<header>
    <h1>Order List</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="view_orders.php">Orders</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="order-list-container">
        <h2>Your Orders</h2>
        <?php
        include '../includes/db.php';

        // Fetch orders and their items
        $sql = "SELECT orders.order_id, orders.order_date, customers.first_name, customers.last_name, 
                       order_items.product_id, order_items.quantity, products.product_name 
                FROM orders
                JOIN customers ON orders.customer_id = customers.customer_id
                JOIN order_items ON orders.order_id = order_items.order_id
                JOIN products ON order_items.product_id = products.product_id
                WHERE orders.customer_id = ? 
                ORDER BY orders.order_date DESC";

        // Assuming customer_id = 1 (you can replace this with session logic in real systems)
        $customer_id = 1;

        // Prepare and execute query
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='order'>";
                echo "<p><strong>Order ID:</strong> " . $row['order_id'] . "</p>";
                echo "<p><strong>Customer:</strong> " . $row['first_name'] . " " . $row['last_name'] . "</p>";
                echo "<p><strong>Product:</strong> " . $row['product_name'] . "</p>";
                echo "<p><strong>Quantity:</strong> " . $row['quantity'] . "</p>";
                echo "<p><strong>Order Date:</strong> " . $row['order_date'] . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No orders found.</p>";
        }

        $conn->close();
        ?>
    </section>
</main>

</body>
</html>
