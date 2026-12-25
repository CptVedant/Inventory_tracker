<?php
session_start();
include 'php/config.php';

// Secure the page - redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$current_user = $_SESSION['user_id'];
$user_check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT manager_id FROM users WHERE id = $current_user"));
$inventory_owner = !empty($user_check['manager_id']) ? $user_check['manager_id'] : $current_user;

$query = "SELECT * FROM products WHERE user_id = $inventory_owner ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// --- METRIC 1: Count different types of products ---
$count_query = "SELECT COUNT(*) as total_types FROM products WHERE user_id = $inventory_owner";
$count_result = mysqli_query($conn, $count_query);
$count_data = mysqli_fetch_assoc($count_result);
$total_types = $count_data['total_types'];

// --- METRIC 2: Sum up total quantity of all items combined ---
$qty_query = "SELECT SUM(quantity) as total_qty FROM products WHERE user_id = $inventory_owner";
$qty_result = mysqli_query($conn, $qty_query);
$qty_data = mysqli_fetch_assoc($qty_result);
$total_qty = !empty($qty_data['total_qty']) ? $qty_data['total_qty'] : 0;

// --- METRIC 3: Calculate Inventory Value (Price * Quantity) ---
$val_query = "SELECT SUM(price * quantity) as total_value FROM products WHERE user_id = $inventory_owner";
$val_result = mysqli_query($conn, $val_query);
$val_data = mysqli_fetch_assoc($val_result);
$total_value = !empty($val_data['total_value']) ? $val_data['total_value'] : 0.00;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InventoryOS - Dashboard</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        /* Dashboard Specific Structural Styles */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-xl);
        }
        .metric-card {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border);
            padding: var(--spacing-lg);
            position: relative;
        }
        .metric-card.cyan { border-left: 4px solid var(--color-accent-primary); }
        .metric-card.magenta { border-left: 4px solid var(--color-accent-danger); }
        .metric-card.emerald { border-left: 4px solid var(--color-accent-secondary); }
        
        .metric-title {
            font-size: 0.75rem;
            color: var(--color-text-secondary);
            text-transform: uppercase;
        }
        .metric-val {
            font-family: var(--font-display);
            font-size: var(--spacing-xl);
            font-weight: 700;
            margin-top: var(--spacing-xs);
        }
        .section-box {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border);
            padding: var(--spacing-lg);
        }
        .section-title {
            font-family: var(--font-display);
            font-size: 1rem;
            margin-bottom: var(--spacing-md);
            text-transform: uppercase;
            border-bottom: 1px solid var(--color-border);
            padding-bottom: var(--spacing-sm);
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .data-table th {
            font-size: 0.75rem;
            color: var(--color-text-secondary);
            text-transform: uppercase;
            padding: var(--spacing-sm);
            border-bottom: 2px solid var(--color-border);
        }
        .data-table td {
            padding: var(--spacing-md) var(--spacing-sm);
            border-bottom: 1px solid var(--color-border);
        }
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
                <span>USER: <?php echo htmlspecialchars($_SESSION['user']); ?></span>
            </div>
        </div>
    </header>

    <div class="container">
        <aside class="sidebar">
            <ul class="nav-menu">
                <li class="nav-item active"><a href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a href="inventory.php">Inventory</a></li>
                <li class="nav-item"><a href="settings.php">Settings</a></li>
                <li class="nav-item"><a href="logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="metrics-grid">
                <div class="metric-card cyan">
                    <div class="metric-title">Inventory Value</div>
                    <div class="metric-val">$<?php echo number_format($total_value, 2); ?></div>
                </div>
                <div class="metric-card magenta">
                    <div class="metric-title">Total Units</div>
                    <div class="metric-val"><?php echo number_format($total_qty); ?></div>
                </div>
                <div class="metric-card emerald">
                    <div class="metric-title">Products</div>
                    <div class="metric-val"><?php echo number_format($total_types); ?></div>
                </div>
            </div>

            <section class="section-box">
                <h2 class="section-title">Current Inventory</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0) { 
                            while($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['product_name']); ?></strong></td>
                                <td><?php echo intval($row['quantity']); ?> units</td>
                                <td>$<?php echo number_format($row['price'], 2); ?></td>
                            </tr>
                        <?php } } else { ?>
                            <tr><td colspan="3" style="color: var(--color-text-tertiary);">Your inventory is empty. <a href="inventory.php" style="color:inherit;text-decoration:underline">Add a product</a> to get started.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>
</html>
