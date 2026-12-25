<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("<p style='color:var(--color-accent-danger);'>Authentication mismatch.</p>");
}

$current_user = $_SESSION['user_id'];

// CALCULATE THE INVENTORY OWNER INSIDE THIS SCRIPT
$user_check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT manager_id FROM users WHERE id = $current_user"));
$inventory_owner = !empty($user_check['manager_id']) ? $user_check['manager_id'] : $current_user;

// Now $inventory_owner will never be blank!
$query = "SELECT * FROM products WHERE user_id = $inventory_owner ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
        <div id="card-<?php echo $id; ?>" style="background: var(--color-bg-secondary); border: 1px solid var(--color-border); padding: var(--spacing-lg); margin-bottom: var(--spacing-md); transition: border-color 0.2s;">
            
            <div id="view-mode-<?php echo $id; ?>">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom: 1px solid var(--color-border); padding-bottom: var(--spacing-sm); margin-bottom: var(--spacing-md);">
                    <h3 style="font-family: var(--font-display); font-size: 1rem; color: var(--color-text-primary); text-transform: uppercase;"><?php echo htmlspecialchars($row['product_name']); ?></h3>
                    <span style="font-size:0.75rem; color: var(--color-text-tertiary);">ID: #<?php echo $id; ?></span>
                </div>
                
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-md); margin-bottom: var(--spacing-md);">
                    <div>
                        <div style="font-size:0.75rem; color: var(--color-text-secondary); text-transform:uppercase;">Volume Level</div>
                        <div style="font-size:1.1rem; font-weight:bold; color: var(--color-accent-secondary);"><?php echo intval($row['quantity']); ?> units</div>
                    </div>
                    <div>
                        <div style="font-size:0.75rem; color: var(--color-text-secondary); text-transform:uppercase;">Unit Valuation</div>
                        <div style="font-size:1.1rem; font-weight:bold; color: var(--color-accent-primary);">$<?php echo number_format($row['price'], 2); ?></div>
                    </div>
                </div>
                
                <div style="display: flex; gap: var(--spacing-sm); margin-top: var(--spacing-md); border-top: 1px solid var(--color-border); padding-top: var(--spacing-md);">
                    <button class="btn-primary" onclick="toggleEdit(<?php echo $id; ?>)" style="padding: 4px 12px; font-size: 0.75rem;">Edit</button>
                    <button class="btn-danger" onclick="deleteProduct(<?php echo $id; ?>)" style="padding: 4px 12px; font-size: 0.75rem;">Delete</button>
                </div>
            </div>

            <div id="edit-mode-<?php echo $id; ?>" style="display: none;">
                <h3 style="font-family: var(--font-display); font-size: 0.875rem; text-transform: uppercase; color: var(--color-accent-warning); margin-bottom: var(--spacing-md);">Edit Product</h3>
                
                <div class="form-group">
                    <label class="form-label">Ident Label</label>
                    <input type="text" id="edit-name-<?php echo $id; ?>" value="<?php echo htmlspecialchars($row['product_name']); ?>" style="width:100%;">
                </div>
                <div class="form-group">
                    <label class="form-label">Stock Change</label>
                    <input type="number" id="edit-qty-<?php echo $id; ?>" value="<?php echo intval($row['quantity']); ?>" style="width:100%;">
                </div>
                <div class="form-group">
                    <label class="form-label">Financial Value ($)</label>
                    <input type="number" id="edit-price-<?php echo $id; ?>" value="<?php echo floatval($row['price']); ?>" step="0.01" style="width:100%;">
                </div>
                
                <div style="display:flex; gap: var(--spacing-sm); margin-top: var(--spacing-lg);">
                    <button class="btn-primary" onclick="updateProduct(<?php echo $id; ?>)" style="background: var(--color-accent-secondary); color: var(--color-bg-primary);">Save Changes</button>
                    <button onclick="toggleEdit(<?php echo $id; ?>)" style="background:transparent; border-color: var(--color-border); color: var(--color-text-secondary);">Cancel</button>
                </div>
            </div>

        </div>
        <?php
    }
} else {
    echo "<div style='background: var(--color-bg-secondary); border: 1px dotted var(--color-border); padding: var(--spacing-xl); text-align:center; color: var(--color-text-tertiary);'>Your inventory is empty. Add your first product to get started.</div>";
}
?>
