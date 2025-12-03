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
            <li><a href="view_orders.php">Order Details</a></li>
        </ul>
    </nav>
</header>

<main>

    <?php
    // Include database connection
    include_once '../includes/db.php'; // Ensure the correct path

    // Fetch products and categories using JOIN
    $sql = "SELECT products.*, categories.category_name 
            FROM products 
            JOIN categories ON products.category_id = categories.category_id
            ORDER BY FIELD(product_name, 'Bed', 'Sofa', 'Chair')";  // Order products: Bed, Sofa, Chair
    $result = $conn->query($sql);

    // Loop through products and display them
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Assign images based on product name
            $image = "";
            switch ($row['product_name']) {
                case 'Bed':
                    $image = 'bed.jpg';
                    break;
                case 'Sofa':
                    $image = 'sofa.jpg';
                    break;
                case 'Chair':
                    $image = 'chair.jpg';
                    break;
                default:
                    $image = 'default.jpg';  // Default image if product not found
            }

            echo "<div class='product'>";
            // Display the image
            echo "<img src='../images/" . $image . "' alt='" . $row['product_name'] . "' class='product-image'>";
            echo "<h3>" . $row['product_name'] . "</h3>";
            echo "<p>" . $row['description'] . "</p>";
            echo "<p>Price: ₱" . number_format($row['price'], 2) . "</p>";
            echo "</div>";
        }
    } else {
        echo "No products found.";
    }

    // Close the connection after the query
    $conn->close();
    ?>

</main>

<footer>
    <p>&copy; 2025 Your Company. All rights reserved.</p>
</footer>

</body>
</html>
