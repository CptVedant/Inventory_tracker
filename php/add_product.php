<?php
session_start(); 
include 'config.php';

// 1. Double check that the session actually exists
if (!isset($_SESSION['user_id'])) {
    die("Error: Unauthenticated action. Please log in first.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/product_validation.php';
    if (!validProduct($_POST)) {
        http_response_code(422);
        exit("Enter a product name, a non-negative whole quantity and a non-negative price with up to two decimal places.");
    }

    $current_user = $_SESSION['user_id'];

    // ADD THIS HIERARCHY CHECK HERE TOO:
    $user_check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT manager_id FROM users WHERE id = $current_user"));
    $inventory_owner = !empty($user_check['manager_id']) ? $user_check['manager_id'] : $current_user;
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    // Check if description is sent from frontend, otherwise leave a default string
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : 'No description provided.';

    // 3. Construct the query cleanly using the exactly matching $current_user variable
    // When inserting, items are tagged directly with the inventory owner's ID (the manager)
    $query = "INSERT INTO products (user_id, product_name, quantity, price, description) 
          VALUES ($inventory_owner, '$product_name', $quantity, $price, '$description')";
              
    if (mysqli_query($conn, $query)) {
        echo "Product Added Successfully";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid Request Method.";
}
?>
