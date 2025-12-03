<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="add_product.css">
<body>

<header>
    <h1>Add a New Product</h1>
    <nav>
        <ul>
            <li><a href="add_category.php">Add Category</a></li>
            <li><a href="add_product.php">Add Product</a></li>
            <li><a href="delete_product.php">Delete Product</a></li>
            <li><a href="edit_product.php">Edit Product</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="form-container">
        <h2>Enter Product Details</h2>
        <form action="add_product.php" method="POST">
            <label for="product_name">Product Name:</label>
            <input type="text" name="product_name" id="product_name" required placeholder="Enter Product Name"><br>

            <label for="description">Description:</label>
            <textarea name="description" id="description" required placeholder="Enter Product Description"></textarea><br>

            <label for="price">Price:</label>
            <input type="number" name="price" id="price" required placeholder="Enter Price" step="0.01"><br>

            <label for="category_id">Category:</label>
            <select name="category_id" id="category_id" required>
                <?php
                include '../includes/db.php'; // Include database connection
                $sql = "SELECT * FROM categories";
                $result = $conn->query($sql);
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['category_id'] . "'>" . $row['category_name'] . "</option>";
                }
                ?>
            </select><br>

            <button type="submit" name="submit">Add Product</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            include '../includes/db.php';  // Ensure database connection

            // Sanitize and prepare data to avoid SQL injection
            $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
            $description = mysqli_real_escape_string($conn, $_POST['description']);
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];

            // Prepare the SQL query with placeholders to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO products (product_name, description, price, category_id) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssdi", $product_name, $description, $price, $category_id); // "ssdi" means string, string, double, integer

            if ($stmt->execute()) {
                echo "<p class='success-message'>New product added successfully!</p>";
            } else {
                echo "<p class='error-message'>Error: " . $stmt->error . "</p>";
            }

            $stmt->close();
        }
        ?>
    </section>
</main>

<footer>
    <p>&copy; 2025 Your Company. All rights reserved.</p>
</footer>

</body>
</html>
