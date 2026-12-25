<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized action.");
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
    $product_id = intval($_POST['id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    // CRITICAL: The WHERE clause contains 'user_id = $current_user' 
    // This stops User A from modifying User B's product via forced parameters.
    // Updates apply to the shared manager space
$query = "UPDATE products 
          SET product_name = '$product_name', quantity = $quantity, price = $price 
          WHERE id = $product_id AND user_id = $inventory_owner";

    if (mysqli_query($conn, $query)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "Product updated successfully.";
        } else {
            echo "No changes made, or item access denied.";
        }
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>
