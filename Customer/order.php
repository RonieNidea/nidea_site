<?php
include '../includes/db.php';

// For now, assuming customer_id = 1 (replace with session logic in production)
session_start();
$customer_id = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : 1;

// Check if product_id is provided
if (!isset($_GET['product_id'])) {
    die("Product ID not specified.");
}

$product_id = intval($_GET['product_id']);

// 1. Check if the product is in stock
$stmt = $conn->prepare("SELECT product_name, stock, price FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$stmt->bind_result($product_name, $stock, $price);
$stmt->fetch();
$stmt->close();

// If the product is out of stock
if ($stock <= 0) {
    die("Sorry, $product_name is out of stock.");
}

// 2. Insert into orders table (order date, customer)
$stmt = $conn->prepare("INSERT INTO orders (customer_id, order_date) VALUES (?, NOW())");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$order_id = $stmt->insert_id;  // Get the newly created order ID
$stmt->close();

// 3. Insert the product into the order_items table
$quantity = 1;  // Default to 1 item (you can modify this to accept quantities)
$stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $order_id, $product_id, $quantity);
$stmt->execute();
$stmt->close();

// 4. Reduce stock of the product
$new_stock = $stock - $quantity;
$stmt = $conn->prepare("UPDATE products SET stock = ? WHERE product_id = ?");
$stmt->bind_param("ii", $new_stock, $product_id);
$stmt->execute();
$stmt->close();

// 5. Redirect back to the product list page with a success message
header("Location: index.php?success=1");
exit;
?>
