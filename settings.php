<?php
session_start();
include 'php/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$current_user = $_SESSION['user_id'];
// Add this right under $current_user = $_SESSION['user_id'];
$user_check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT manager_id FROM users WHERE id = $current_user"));
$inventory_owner = !empty($user_check['manager_id']) ? $user_check['manager_id'] : $current_user;

// Fetch latest account state
$user_query = "SELECT * FROM users WHERE id = $current_user";
$user_result = mysqli_query($conn, $user_query);
$user_data = mysqli_fetch_assoc($user_result);

$username = $user_data['username'];
$email = $user_data['email'];
$role = strtoupper($user_data['role']);
$profile_info = !empty($user_data['profile_info']) ? $user_data['profile_info'] : 'No operational bio provided.';
$initials = strtoupper(substr($username, 0, 2));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InventoryOS - System Settings</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        .settings-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: var(--spacing-xl);
        }
        .settings-tabs {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-xs);
        }
        .tab-btn {
            background: transparent;
            color: var(--color-text-secondary);
            border: 1px solid transparent;
            text-align: left;
            padding: var(--spacing-sm) var(--spacing-md);
            width: 100%;
        }
        .tab-btn:hover, .tab-btn.active {
            color: var(--color-accent-primary);
            background: var(--color-bg-secondary);
            border-color: var(--color-border);
        }
        .settings-panel {
            background: var(--color-bg-secondary);
            border: 1px solid var(--color-border);
            padding: var(--spacing-xl);
            display: none;
        }
        .settings-panel.active { display: block; }
        .avatar-frame {
            width: 90px;
            height: 90px;
            background: var(--color-bg-tertiary);
            border: 2px dashed var(--color-accent-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-size: 1.5rem;
            color: var(--color-accent-primary);
            margin-bottom: var(--spacing-md);
        }
        .role-badge {
            display: inline-block;
            font-size: 0.7rem;
            padding: 2px 6px;
            font-weight: bold;
            border-radius: 3px;
            margin-left: var(--spacing-sm);
        }
        .role-manager { background: rgba(0,217,255,0.1); color: var(--color-accent-primary); border: 1px solid var(--color-accent-primary); }
        .role-employee { background: rgba(90,100,120,0.2); color: var(--color-text-secondary); border: 1px solid var(--color-border); }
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
                <span class="status-indicator">SECURE NODE</span>
                <span>OPERATOR: <?php echo htmlspecialchars($username); ?> 
                    <span class="role-badge <?php echo ($role === 'MANAGER') ? 'role-manager' : 'role-employee'; ?>"><?php echo $role; ?></span>
                </span>
            </div>
        </div>
    </header>

    <div class="container">
        <aside class="sidebar">
            <ul class="nav-menu">
                <li class="nav-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a href="inventory.php">Inventory</a></li>
                <li class="nav-item active"><a href="settings.php">Settings</a></li>
                <li class="nav-item"><a href="logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="settings-layout">
                <div class="settings-tabs">
                    <button class="tab-btn active" onclick="switchTab('profile')">Profile Configuration</button>
                    <button class="tab-btn" onclick="switchTab('security')">Security & Keys</button>
                    <?php if($role === 'MANAGER'): ?>
                        <button class="tab-btn" onclick="switchTab('access')">Clearance Matrix</button>
                    <?php endif; ?>
                    <button class="tab-btn" onclick="switchTab('support')">Tactical Support</button>
                </div>

                <div class="settings-content">
                    
                    <div id="panel-profile" class="settings-panel active">
                        <div class="avatar-frame"><?php echo $initials; ?></div>
                        <form action="php/update_settings.php" method="POST">
                            <input type="hidden" name="action" value="update_profile">
                            <div class="form-group">
                                <label class="form-label">System Username</label>
                                <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Network Email Address</label>
                                <input type="email" value="<?php echo htmlspecialchars($email); ?>" disabled style="opacity:0.5; cursor:not-allowed;">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Operational Profile Info</label>
                                <textarea name="profile_info" rows="3" style="background: var(--color-bg-tertiary); border:1px solid var(--color-border); color:white; padding:10px; font-family:var(--font-body);"><?php echo htmlspecialchars($profile_info); ?></textarea>
                            </div>
                            <button type="submit" class="btn-primary">Save Profile</button>
                        </form>
                    </div>

                    <div id="panel-security" class="settings-panel">
                        <form action="php/update_settings.php" method="POST">
                            <input type="hidden" name="action" value="update_password">
                            <div class="form-group">
                                <label class="form-label">Current Passkey</label>
                                <input type="password" name="current_password" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">New Custom Passkey</label>
                                <input type="password" name="new_password" required>
                            </div>
                            <button type="submit" class="btn-primary" style="background:var(--color-accent-warning); color:black;">Re-key Authentication</button>
                        </form>
                    </div>

                    <?php if ($role === 'MANAGER'): ?>
                    <div id="panel-access" class="settings-panel">
                        
                        <h3 style="font-family:var(--font-display); font-size:0.875rem; text-transform:uppercase; color:var(--color-accent-primary); margin-bottom:var(--spacing-md);">User Clearance Provisioning</h3>
                        <form action="php/update_settings.php" method="POST">
                            <input type="hidden" name="action" value="update_clearance">
                            <div class="form-group">
                                <label class="form-label">Target Operator Email</label>
                                <input type="email" name="target_email" placeholder="employee@company.com" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Assigned Clearance Level</label>
                                <select name="target_role">
                                    <option value="employee">Employee (Restricted Manifest)</option>
                                    <option value="manager">Manager (Full Structural Access)</option>
                                </select>
                            </div>
                            <button type="submit" class="btn-primary" style="background:var(--color-accent-secondary); color:black;">Commit Clearance Override</button>
                        </form>

                        <div style="margin-top: var(--spacing-xl); border-top: 1px dashed var(--color-accent-danger); padding-top: var(--spacing-lg);">
                            <h3 style="font-family:var(--font-display); font-size:0.875rem; text-transform:uppercase; color:var(--color-accent-danger); margin-bottom:var(--spacing-md);">Node Termination Vector (Fire User)</h3>
                            <p style="color:var(--color-text-secondary); margin-bottom:var(--spacing-md); font-size:0.8rem;">Permanently evict an operative from the database network. If targeting a manager, their subordinates will lose reporting structures safely.</p>
                            
                            <form action="php/update_settings.php" method="POST" onsubmit="return confirm('CRITICAL WARNING: Are you sure you want to permanently fire and delete this user from the system node network?');">
                                <input type="hidden" name="action" value="terminate_user">
                                <div class="form-group">
                                    <label class="form-label">Operator Email to Terminate</label>
                                    <input type="email" name="target_email" placeholder="fired-operative@company.com" required style="border-color: var(--color-accent-danger);">
                                </div>
                                <button type="submit" class="btn-danger" style="width:100%; font-weight:bold; padding:10px;">Execute Core Separation</button>
                            </form>
                        </div>

                    </div>
                    <?php endif; ?>

                    <div id="panel-support" class="settings-panel">
                        <h3 style="font-family:var(--font-display); font-size:0.875rem; text-transform:uppercase; margin-bottom:var(--spacing-md);">Contact Support Terminal</h3>
                        <p style="color:var(--color-text-secondary); margin-bottom:var(--spacing-md);">If structural sync errors or database exceptions occur across your node terminal, dispatch a logs report file.</p>
                        <div style="border: 1px solid var(--color-border); padding:var(--spacing-md); background:var(--color-bg-tertiary); font-size:0.8rem;">
                            <div><strong>Support Comms Link:</strong> support@inventoryos.internal</div>
                            <div style="margin-top:5px;"><strong>Node Reference ID:</strong> <?php echo md5($current_user); ?></div>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <script>
        // Tab switching controller
        function switchTab(tabId) {
            document.querySelectorAll('.settings-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            
            document.getElementById(`panel-${tabId}`).classList.add('active');
            event.currentTarget.classList.add('active');
        }
    </script>
</body>
</html>