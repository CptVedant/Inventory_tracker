<?php
// 1. Start session tracking to identify the logged-in user
session_start();

// 2. INCLUDE YOUR DATABASE CONFIG FILE HERE SO PHP SEES $conn!
include 'php/config.php';

// Secure the page - if they aren't logged in, redirect them to the login screen
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// 3. DEFINE $current_user BEFORE RUNNING THE HIERARCHY QUERY
$current_user = $_SESSION['user_id'];

// 4. Safely query the database using both $conn and $current_user
$user_check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT manager_id FROM users WHERE id = $current_user"));
$inventory_owner = !empty($user_check['manager_id']) ? $user_check['manager_id'] : $current_user;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InventoryOS - Management Control</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        .split-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: var(--spacing-xl);
        }
        .panel {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border);
            padding: var(--spacing-lg);
            height: fit-content;
        }
        .panel-title {
            font-family: var(--font-display);
            font-size: 0.875rem;
            text-transform: uppercase;
            margin-bottom: var(--spacing-md);
            color: var(--color-accent-primary);
        }
        .input-stack {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-md);
        }
        .w-full { width: 100%; }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="header-content">
            <div class="logo-section">
                <h1 class="logo-text">InventoryOS</h1>
            </div>
            <div class="header-status">
                <span class="status-indicator">SYSTEM ACTIVE</span>
                <span>OPERATOR: <?php echo htmlspecialchars($_SESSION['user']); ?></span>
            </div>
        </div>
    </header>

    <div class="container">
        <aside class="sidebar">
            <ul class="nav-menu">
                <li class="nav-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="nav-item active"><a href="inventory.php">Inventory</a></li>
                <li class="nav-item"><a href="settings.php">Settings</a></li>
                <li class="nav-item"><a href="logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="split-layout">
                <div class="panel">
                    <h2 class="panel-title">Add Product</h2>
                    <form class="input-stack" onsubmit="event.preventDefault(); addProduct()">
                        <div class="form-group">
                            <label class="form-label">Product Name</label>
                            <input type="text" id="productName" placeholder="e.g. Core Compressor" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Quantity</label>
                            <input type="number" id="quantity" min="0" placeholder="Units" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Unit Price ($)</label>
                            <input type="number" id="price" min="0" placeholder="0.00" step="0.01" required>
                        </div>
                        <button class="btn-primary w-full" type="submit">Add Product</button>
                    </form>
                </div>

                <div>
                    <p id="feedback" role="status"></p><div id="inventoryList"></div>
                </div>
            </div>
        </main>
    </div>

    <script src="js/inventory.js"></script>
</body>
</html>