<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Access Denied");
}

$current_user = $_SESSION['user_id'];
$action = $_POST['action'];

if ($action === 'update_profile') {
    $new_username = mysqli_real_escape_string($conn, $_POST['username']);
    $new_bio = mysqli_real_escape_string($conn, $_POST['profile_info']);
    
    $query = "UPDATE users SET username = '$new_username', profile_info = '$new_bio' WHERE id = $current_user";
    if (mysqli_query($conn, $query)) {
        $_SESSION['user'] = $new_username; // Sync navigation title immediately
        header('Location: ../settings.php?success=profile');
    } else {
        echo "Error saving records: " . mysqli_error($conn);
    }
} 

elseif ($action === 'update_password') {
    $current_pass = $_POST['current_password'];
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    
    // Pull active password hash
    $res = mysqli_query($conn, "SELECT password FROM users WHERE id = $current_user");
    $user = mysqli_fetch_assoc($res);
    
    if ($user && password_verify($current_pass, $user['password'])) {
        mysqli_query($conn, "UPDATE users SET password = '$new_pass' WHERE id = $current_user");
        header('Location: ../settings.php?success=password');
    } else {
        die("Security Mismatch: Current passkey string is invalid.");
    }
} 
elseif ($action === 'update_clearance') {
    // 1. Confirm executing user has manager validation authority
    $auth_res = mysqli_query($conn, "SELECT role FROM users WHERE id = $current_user");
    $auth_user = mysqli_fetch_assoc($auth_res);
    
    if (strtoupper($auth_user['role']) !== 'MANAGER') {
        die("Security Exception: Access Level Privilege Violation.");
    }
    
    $target_email = mysqli_real_escape_string($conn, $_POST['target_email']);
    $target_role = mysqli_real_escape_string($conn, $_POST['target_role']);
    
    // Find target user information first to look up their current ID and status
    $target_look = mysqli_query($conn, "SELECT id, role FROM users WHERE email = '$target_email'");
    if (mysqli_num_rows($target_look) === 0) {
        die("Override Failed: Target network email address not found.");
    }
    
    $target_user = mysqli_fetch_assoc($target_look);
    $target_id = $target_user['id'];
    $current_role = strtoupper($target_user['role']);
    
    // --- SPECIAL HANDLING: Demoting an Active Manager ---
    if ($current_role === 'MANAGER' && $target_role === 'employee') {
        // Find all subordinate employees linked to this manager
        // Clean break: Set their manager_id to NULL so their shared inventory returns to independent state
        $cleanup_query = "UPDATE users SET manager_id = NULL WHERE manager_id = $target_id";
        mysqli_query($conn, $cleanup_query);
        
        // Now link this demoted manager to the current logged-in manager (their new supervisor)
        $query = "UPDATE users SET role = 'employee', manager_id = $current_user WHERE id = $target_id";
    } 
    
    // --- STANDARD HANDLING: Linking a regular employee ---
    elseif ($target_role === 'employee') {
        $query = "UPDATE users SET role = 'employee', manager_id = $current_user WHERE id = $target_id";
    } 
    
    // --- UPGRADING: Turning an employee back into an independent manager ---
    else {
        $query = "UPDATE users SET role = 'manager', manager_id = NULL WHERE id = $target_id";
    }
    
    mysqli_query($conn, $query);
    
    if (mysqli_affected_rows($conn) > 0) {
        header('Location: ../settings.php?success=clearance');
    } else {
        header('Location: ../settings.php?error=no_changes');
    }
}
// Append this block to the bottom of php/update_settings.php before the closing tags
elseif ($action === 'terminate_user') {
    // Confirm executing user is a manager
    $auth_res = mysqli_query($conn, "SELECT role FROM users WHERE id = $current_user");
    $auth_user = mysqli_fetch_assoc($auth_res);
    
    if (strtoupper($auth_user['role']) !== 'MANAGER') {
        die("Security Exception: Access Level Privilege Violation.");
    }
    
    $target_email = mysqli_real_escape_string($conn, $_POST['target_email']);
    
    // Find info on the target being terminated
    $look = mysqli_query($conn, "SELECT id, role FROM users WHERE email = '$target_email'");
    if (mysqli_num_rows($look) === 0) {
        die("Termination Aborted: Operative network email not found.");
    }
    
    $target_user = mysqli_fetch_assoc($look);
    $target_id = $target_user['id'];
    
    // Prevent self-termination safety check
    if ($target_id == $current_user) {
        die("Operation Blocked: Cannot execute separation on your own core master account.");
    }
    
    // DATA PROTECTION CLEANUP:
    // 1. If they were a manager, orphaned employees are set to NULL (independent storage states)
    mysqli_query($conn, "UPDATE users SET manager_id = NULL WHERE manager_id = $target_id");
    
    // 2. If they were an employee, clear their link reference just in case
    mysqli_query($conn, "UPDATE users SET manager_id = NULL WHERE id = $target_id");
    
    // 3. Delete the user row completely from the database network
    $delete_query = "DELETE FROM users WHERE id = $target_id";
    
    if (mysqli_query($conn, $delete_query)) {
        header('Location: ../settings.php?success=terminated');
    } else {
        echo "Database Exception: " . mysqli_error($conn);
    }
}
?>