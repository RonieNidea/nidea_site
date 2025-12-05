<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <h1>Welcome to the Furniture</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
        </ul>
    </nav>
</header>

<main>
<?php
include '../includes/db.php';

// Show success message
if (isset($_GET['success'])) {
    echo "<p class='success-msg'>Order placed successfully!</p>";
}

// Fetch products and categories
$sql = "SELECT products.*, categories.category_name 
        FROM products 
        JOIN categories ON products.category_id = categories.category_id
        ORDER BY FIELD(product_name, 'Bed', 'Sofa', 'Chair')";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $image = match($row['product_name']) {
            'Bed' => 'bed.jpg',
            'Sofa' => 'sofa.jpg',
            'Chair' => 'chair.jpg',
            default => 'default.jpg'
        };

        echo "<div class='product'>";
        echo "<img src='../images/{$image}' alt='" . htmlspecialchars($row['product_name']) . "' class='product-image'>";
        echo "<h3>" . htmlspecialchars($row['product_name']) . "</h3>";
        echo "<p>" . htmlspecialchars($row['description']) . "</p>";
        echo "<p>Price: ₱" . number_format($row['price'], 2) . "</p>";
        echo "<p>Stock: " . intval($row['stock']) . "</p>";

        if (intval($row['stock']) > 0) {
            echo "<a href='order.php?product_id=" . intval($row['product_id']) . "' class='btn'>Buy Now</a>";
        } else {
            echo "<button class='btn' disabled>Out of Stock</button>";
        }

        echo "</div>";
    }
} else {
    echo "<p>No products found.</p>";
}

$conn->close();
?>
</main>
</body>
</html>
