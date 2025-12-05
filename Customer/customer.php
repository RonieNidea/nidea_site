$customer_id = 123;  // Replace with the actual dynamic value you're working with

$query = "SELECT * FROM customers WHERE customer_id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param('i', $customer_id);  // 'i' indicates that the parameter is an integer
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Customer exists
    while ($row = $result->fetch_assoc()) {
        echo "Customer ID: " . $row['customer_id'];
        // Process other fields...
    }
} else {
    // Handle the case where the customer does not exist
    echo "No customer found with that ID.";
}
