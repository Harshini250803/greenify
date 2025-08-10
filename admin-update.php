<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the necessary data is present
    if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
        // Sanitize inputs to prevent SQL injection
        $product_id = $mysqli->real_escape_string($_POST['product_id']);
        $new_quantity = $mysqli->real_escape_string($_POST['quantity']);

        // Update the quantity for the specific product in the database
        $update_query = "UPDATE products SET qty = '$new_quantity' WHERE id = '$product_id'";
        $result = $mysqli->query($update_query);

        if ($result) {
            // Quantity updated successfully
            header("Location: index.php"); // Redirect to a relevant page after successful update
            exit();
        } else {
            // Error occurred while updating quantity
            echo "Error updating quantity: " . $mysqli->error;
        }
    } else {
        // Handle if product ID or quantity is not set
        echo "Product ID or quantity is missing!";
    }
} else {
    // Redirect if accessed directly without POST request
    header("Location: index.php");
    exit();
}
?>
