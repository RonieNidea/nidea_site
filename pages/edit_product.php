<?php
include '../includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Products</title>
    <link rel="stylesheet" href="add_product.css">
</head>
<body>

<header>
    <h1>Edit Products</h1>
    <nav>
        <ul>
            <li><a href="add_category.php">Add Category</a></li>
            <li><a href="add_product.php">Add Product</a></li>
            <li><a href="edit_product.php">Edit Product</a></li>
        </ul>
    </nav>
</header>

<main>
<section class="form-container">

<?php
// DELETE PRODUCT
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<p class='success-message'>Product deleted successfully!</p>";
    } else {
        echo "<p class='error-message'>Error deleting product.</p>";
    }

    $stmt->close();
}

// UPDATE PRODUCT
if (isset($_POST['update'])) {
    $id = intval($_POST['product_id']);
    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    $stmt = $conn->prepare("UPDATE products SET product_name=?, description=?, price=?, category_id=? WHERE product_id=?");
    $stmt->bind_param("ssdii", $name, $description, $price, $category_id, $id);

    if ($stmt->execute()) {
        echo "<p class='success-message'>Product updated successfully!</p>";
    } else {
        echo "<p class='error-message'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

// EDIT FORM (show when edit button clicked)
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);

    $product = $conn->query("SELECT * FROM products WHERE product_id = $id")->fetch_assoc();
?>

<h2>Edit Product</h2>
<form method="POST">
    <input type="hidden" name="product_id" value="<?= $product['product_id']; ?>">

    <label>Product Name:</label>
    <input type="text" name="product_name" value="<?= $product['product_name']; ?>" required>

    <label>Description:</label>
    <textarea name="description" required><?= $product['description']; ?></textarea>

    <label>Price:</label>
    <input type="number" name="price" value="<?= $product['price']; ?>" step="0.01" required>

    <label>Category:</label>
    <select name="category_id">
        <?php
        $categories = $conn->query("SELECT * FROM categories");
        while ($cat = $categories->fetch_assoc()) {
            $selected = ($cat['category_id'] == $product['category_id']) ? "selected" : "";
            echo "<option value='{$cat['category_id']}' $selected>{$cat['category_name']}</option>";
        }
        ?>
    </select>

    <button type="submit" name="update">Update Product</button>
</form>

<?php
} else {
// DEFAULT VIEW — SHOW PRODUCT LIST
?>

<h2>All Products</h2>
<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Category</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>

<?php
$sql = "SELECT p.*, c.category_name FROM products p 
        LEFT JOIN categories c ON p.category_id = c.category_id";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "
    <tr>
        <td>{$row['product_name']}</td>
        <td>{$row['description']}</td>
        <td>{$row['price']}</td>
        <td>{$row['category_name']}</td>
        <td><a href='edit_product.php?edit={$row['product_id']}'>Edit</a></td>
        <td><a href='edit_product.php?delete={$row['product_id']}' onclick=\"return confirm('Are you sure you want to delete this product?');\">Delete</a></td>
    </tr>";
}
?>

</table>

<?php } // end else ?>
</section>
</main>

<footer>
    <p>&copy; 2025 Your Company. All rights reserved.</p>
</footer>

</body>
</html>