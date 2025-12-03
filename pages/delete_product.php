<!-- delete_product.php -->
<?php
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Delete product from the database
    include '../includes/db.php';
    $sql = "DELETE FROM products WHERE product_id = $product_id";
    if ($conn->query($sql) === TRUE) {
        echo "Product deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
