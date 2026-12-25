<?php
session_start(); // MUST BE AT THE VERY TOP
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        $_SESSION['user_id'] = $user['id']; 
        
        // Save who owns the inventory space they should be working in!
        // If they have a manager, work in manager's ID. Otherwise, work in their own ID.
        $_SESSION['inventory_owner_id'] = !empty($user['manager_id']) ? $user['manager_id'] : $user['id'];
        
        header('Location: ../dashboard.php');
        exit();
    }
}

?>