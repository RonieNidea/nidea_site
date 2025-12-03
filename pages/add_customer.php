<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Customer</title>
    <link rel="stylesheet" href="add_customer.css">
</head>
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
        <h2>Enter Customer Details</h2>
        <form action="add_customer.php" method="POST">
            <label for="first_name">First Name:</label>
            <input type="text" name="first_name" id="first_name" required><br>

            <label for="last_name">Last Name:</label>
            <input type="text" name="last_name" id="last_name" required><br>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required><br>

            <label for="phone_number">Phone Number:</label>
            <input type="text" name="phone_number" id="phone_number" pattern="^[0-9]{10}$" title="Enter a valid 10-digit phone number"><br>

            <button type="submit" name="submit">Add Customer</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            include '../includes/db.php';  // Database connection

            // Collecting form data and preventing SQL injection
            $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
            $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);

            // Using prepared statements to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO customers (first_name, last_name, email, phone_number) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $first_name, $last_name, $email, $phone_number);

            if ($stmt->execute()) {
                echo "<p class='success-message'>New customer added successfully!</p>";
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
