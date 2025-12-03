<!-- edit_product.php -->
<?php
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Fetch product details
    include '../includes/db.php';
    $sql = "SELECT * FROM products WHERE product_id = $product_id";
    $result = $conn->query($sql);
    $product = $result->fetch_assoc();
}
?>

<form action="edit_product.php?id=<?php echo $product['product_id']; ?>" method="POST">
    <label for="product_name">Product Name:</label>
    <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>" required><br>

    <label for="description">Description:</label>
    <textarea name="description" required><?php echo $product['description']; ?></textarea><br>

    <label for="price">Price:</label>
    <input type="number" name="price" value="<?php echo $product['price']; ?>" required><br>

    <label for="category_id">Category:</label>
    <select name="category_id" id="category_id">
        <?php
        // Fetch categories for dropdown
        $sql = "SELECT * FROM categories";
        $categories = $conn->query($sql);
        while ($category = $categories->fetch_assoc()) {
            echo "<option value='" . $category['category_id'] . "'" . 
                 ($category['category_id'] == $product['category_id'] ? ' selected' : '') . 
                 ">" . $category['category_name'] . "</option>";
        }
        ?>
    </select><br>

    <button type="submit" name="submit">Update Product</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    // Update product details in the database
    $sql = "UPDATE products SET product_name = '$product_name', description = '$description', 
            price = '$price', category_id = '$category_id' WHERE product_id = $product_id";
    if ($conn->query($sql) === TRUE) {
        echo "Product updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
