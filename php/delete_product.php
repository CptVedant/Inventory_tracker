<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized action.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_user = $_SESSION['user_id'];

    // ADD THIS HIERARCHY CHECK HERE TOO:
    $user_check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT manager_id FROM users WHERE id = $current_user"));
    $inventory_owner = !empty($user_check['manager_id']) ? $user_check['manager_id'] : $current_user;
    $product_id = intval($_POST['id']);

    // CRITICAL SECURITY: Only drop rows where item ID and active user session match!
    // Depletions drop items from the shared manager space
$query = "DELETE FROM products WHERE id = $product_id AND user_id = $inventory_owner";

    if (mysqli_query($conn, $query)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "Product deleted.";
        } else {
            echo "Error: Operation blocked or item not found.";
        }
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>