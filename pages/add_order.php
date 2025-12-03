<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Order</title>
    <link rel="stylesheet" href="../css/add_order.css"> <!-- Link to external CSS file -->
</head>
<body>

<header>
    <h1>Place an Order</h1>
    <nav>
        <ul>
            <li><a href="add_product.php">Add Product</a></li>
            <li><a href="add_order.php">Place Order</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="form-container">
        <h2>Enter Order Details</h2>
        <form action="add_order.php" method="POST">
            <label for="customer_id">Customer:</label>
            <select name="customer_id" id="customer_id" required>
                <?php
                include '../includes/db.php';
                $sql = "SELECT * FROM customers";
                $result = $conn->query($sql);
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['customer_id'] . "'>" . $row['first_name'] . " " . $row['last_name'] . "</option>";
                }
                ?>
            </select><br>

            <label for="product_id">Product:</label>
            <select name="product_id[]" id="product_id" multiple required>
                <?php
                $sql = "SELECT * FROM products";
                $result = $conn->query($sql);
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['product_id'] . "'>" . $row['product_name'] . "</option>";
                }
                ?>
            </select><br>

            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity[]" required min="1"><br>

            <button type="submit" name="submit">Place Order</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            include '../includes/db.php';

            $customer_id = $_POST['customer_id'];
            $product_ids = $_POST['product_id'];
            $quantities = $_POST['quantity'];

            // Insert order into orders table
            $sql = "INSERT INTO orders (customer_id) VALUES ('$customer_id')";
            if ($conn->query($sql) === TRUE) {
                $order_id = $conn->insert_id;

                // Insert order items into order_items table
                for ($i = 0; $i < count($product_ids); $i++) {
                    $product_id = $product_ids[$i];
                    $quantity = $quantities[$i];

                    $sql = "INSERT INTO order_items (order_id, product_id, quantity) 
                            VALUES ('$order_id', '$product_id', '$quantity')";
                    $conn->query($sql);
                }

                echo "<p class='success-message'>Order placed successfully!</p>";
            } else {
                echo "<p class='error-message'>Error: " . $conn->error . "</p>";
            }
        }
        ?>
    </section>
</main>

<footer>
    <p>&copy; 2025 Your Company. All rights reserved.</p>
</footer>

</body>
</html>
