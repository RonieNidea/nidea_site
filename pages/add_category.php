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
            <li><a href="delete_product.php">Add Customer</a></li>
            <li><a href="edit_product.php">Edit Product</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="form-container">
        <h2>Enter Category Details</h2>
        <form action="add_category.php" method="POST">
            <label for="category_name">Category Name:</label>
            <input type="text" name="category_name" id="category_name" required placeholder="Enter Category Name"><br>
            <button type="submit" name="submit" class="btn-submit">Add Category</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            include '../includes/db.php';  // Include database connection

            $category_name = $_POST['category_name'];

            $sql = "INSERT INTO categories (category_name) VALUES ('$category_name')";
            if ($conn->query($sql) === TRUE) {
                echo "<p class='success-message'>New category added successfully!</p>";
            } else {
                echo "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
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
