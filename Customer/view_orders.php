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
            <li><a href="view_orders.php">View Orders</a></li>
            <li><a href="view_orders.php">Order Details</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="order-list-container">
        <h2>Orders</h2>
        <?php
        include '../includes/db.php';
        $sql = "SELECT orders.*, customers.first_name, customers.last_name 
                FROM orders 
                JOIN customers ON orders.customer_id = customers.customer_id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='order'>";
                echo "<p><strong>Order ID:</strong> " . $row['order_id'] . "</p>";
                echo "<p><strong>Customer:</strong> " . $row['first_name'] . " " . $row['last_name'] . "</p>";
                echo "<p><strong>Order Date:</strong> " . $row['order_date'] . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No orders found.</p>";
        }
        ?>
    </section>
</main>

<footer>
    <p>&copy; 2025 Your Company. All rights reserved.</p>
</footer>

</body>
</html>
