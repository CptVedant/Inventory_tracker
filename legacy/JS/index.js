// ========================================
// InventoryOS - Main Application Logic
// ========================================

// State Management
let inventory = [];
let activityLog = [];
let nextId = 1;

// Initialize Application
document.addEventListener('DOMContentLoaded', () => {
    initializeApp();
    loadFromLocalStorage();
    setupEventListeners();
    updateDashboard();
    updateInventoryTable();
    updateClock();
});

// Initialize App
function initializeApp() {
    console.log('InventoryOS initialized');
    addActivity('System initialized successfully');
}

// Update Clock
function updateClock() {
    const clockElement = document.getElementById('currentTime');
    
    function update() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', { 
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        const dateString = now.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
        clockElement.textContent = `${dateString} ${timeString}`;
    }
    
    update();
    setInterval(update, 1000);
}

// Event Listeners Setup
function setupEventListeners() {
    // Navigation
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        item.addEventListener('click', () => handleNavigation(item));
    });
    
    // Add Item Form
    const addItemForm = document.getElementById('addItemForm');
    addItemForm.addEventListener('submit', handleAddItem);
    
    // Reset Form
    const resetBtn = document.getElementById('resetForm');
    resetBtn.addEventListener('click', () => {
        addItemForm.reset();
        addActivity('Form reset');
    });
    
    // Refresh Dashboard
    const refreshBtn = document.getElementById('refreshDashboard');
    refreshBtn.addEventListener('click', () => {
        updateDashboard();
        addActivity('Dashboard refreshed');
    });
    
    // Search Inventory
    const searchInput = document.getElementById('searchInventory');
    searchInput.addEventListener('input', handleSearch);
    
    // Clear All Data
    const clearDataBtn = document.getElementById('clearAllData');
    clearDataBtn.addEventListener('click', handleClearAllData);
}

// Navigation Handler
function handleNavigation(clickedItem) {
    // Update nav items
    document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.remove('active');
    });
    clickedItem.classList.add('active');
    
    // Update content sections
    const targetSection = clickedItem.dataset.section;
    document.querySelectorAll('.content-section').forEach(section => {
        section.classList.remove('active');
    });
    document.getElementById(targetSection).classList.add('active');
    
    addActivity(`Navigated to ${targetSection}`);
}

// Add Item Handler
function handleAddItem(e) {
    e.preventDefault();
    
    const itemData = {
        id: nextId++,
        name: document.getElementById('itemName').value.trim(),
        category: document.getElementById('itemCategory').value,
        quantity: parseInt(document.getElementById('itemQuantity').value),
        price: parseFloat(document.getElementById('itemPrice').value),
        sku: document.getElementById('itemSKU').value.trim() || `SKU-${Date.now()}`,
        minStock: parseInt(document.getElementById('itemMinStock').value) || 10,
        description: document.getElementById('itemDescription').value.trim(),
        addedDate: new Date().toISOString()
    };
    
    inventory.push(itemData);
    saveToLocalStorage();
    
    // Update UI
    updateDashboard();
    updateInventoryTable();
    
    // Reset form and show success
    document.getElementById('addItemForm').reset();
    addActivity(`Added new item: ${itemData.name}`);
    
    // Switch to inventory view
    document.querySelector('[data-section="inventory"]').click();
    
    // Show success animation
    showNotification(`Item "${itemData.name}" added successfully!`, 'success');
}

// Update Dashboard
function updateDashboard() {
    // Calculate stats
    const totalItems = inventory.length;
    const lowStockItems = inventory.filter(item => item.quantity <= item.minStock).length;
    const totalValue = inventory.reduce((sum, item) => sum + (item.quantity * item.price), 0);
    const categories = [...new Set(inventory.map(item => item.category))].length;
    
    // Update DOM
    document.getElementById('totalItems').textContent = totalItems;
    document.getElementById('lowStock').textContent = lowStockItems;
    document.getElementById('totalValue').textContent = `₹${totalValue.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    document.getElementById('totalCategories').textContent = categories;
    
    // Update activity log
    updateActivityDisplay();
}

// Update Inventory Table
function updateInventoryTable() {
    const tbody = document.getElementById('inventoryTableBody');
    
    if (inventory.length === 0) {
        tbody.innerHTML = `
            <tr class="empty-state">
                <td colspan="8">No items in inventory. Add your first item to get started.</td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = inventory.map(item => {
        const totalValue = item.quantity * item.price;
        const status = getItemStatus(item);
        
        return `
            <tr data-id="${item.id}">
                <td>${item.id}</td>
                <td><strong>${item.name}</strong></td>
                <td>${formatCategory(item.category)}</td>
                <td>${item.quantity}</td>
                <td>₹${item.price.toFixed(2)}</td>
                <td>₹${totalValue.toFixed(2)}</td>
                <td><span class="status-badge ${status.class}">${status.text}</span></td>
                <td>
                    <button class="action-btn" onclick="editItem(${item.id})">Edit</button>
                    <button class="action-btn delete" onclick="deleteItem(${item.id})">Delete</button>
                </td>
            </tr>
        `;
    }).join('');
}

// Get Item Status
function getItemStatus(item) {
    if (item.quantity === 0) {
        return { class: 'out-of-stock', text: 'Out of Stock' };
    } else if (item.quantity <= item.minStock) {
        return { class: 'low-stock', text: 'Low Stock' };
    } else {
        return { class: 'in-stock', text: 'In Stock' };
    }
}

// Format Category
function formatCategory(category) {
    return category
        .split('-')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

// Edit Item
function editItem(id) {
    const item = inventory.find(i => i.id === id);
    if (!item) return;
    
    // Fill form with item data
    document.getElementById('itemName').value = item.name;
    document.getElementById('itemCategory').value = item.category;
    document.getElementById('itemQuantity').value = item.quantity;
    document.getElementById('itemPrice').value = item.price;
    document.getElementById('itemSKU').value = item.sku;
    document.getElementById('itemMinStock').value = item.minStock;
    document.getElementById('itemDescription').value = item.description;
    
    // Remove item from inventory (will be re-added on submit)
    inventory = inventory.filter(i => i.id !== id);
    saveToLocalStorage();
    updateInventoryTable();
    updateDashboard();
    
    // Navigate to add item section
    document.querySelector('[data-section="add-item"]').click();
    
    addActivity(`Editing item: ${item.name}`);
}

// Delete Item
function deleteItem(id) {
    const item = inventory.find(i => i.id === id);
    if (!item) return;
    
    if (confirm(`Are you sure you want to delete "${item.name}"?`)) {
        inventory = inventory.filter(i => i.id !== id);
        saveToLocalStorage();
        updateInventoryTable();
        updateDashboard();
        
        addActivity(`Deleted item: ${item.name}`);
        showNotification(`Item "${item.name}" deleted`, 'warning');
    }
}

// Search Handler
function handleSearch(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#inventoryTableBody tr');
    
    rows.forEach(row => {
        if (row.classList.contains('empty-state')) return;
        
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
}

// Clear All Data
function handleClearAllData() {
    if (confirm('⚠️ WARNING: This will delete all inventory data. This action cannot be undone. Are you sure?')) {
        if (confirm('This is your final confirmation. All data will be permanently deleted.')) {
            inventory = [];
            activityLog = [];
            nextId = 1;
            localStorage.clear();
            
            updateDashboard();
            updateInventoryTable();
            
            addActivity('All data cleared');
            showNotification('All data has been cleared', 'danger');
        }
    }
}

// Activity Log
function addActivity(message) {
    const activity = {
        message,
        timestamp: new Date()
    };
    
    activityLog.unshift(activity);
    
    // Keep only last 10 activities
    if (activityLog.length > 10) {
        activityLog = activityLog.slice(0, 10);
    }
    
    updateActivityDisplay();
}

function updateActivityDisplay() {
    const activityList = document.getElementById('activityList');
    
    activityList.innerHTML = activityLog.map((activity, index) => {
        const timeAgo = getTimeAgo(activity.timestamp);
        return `
            <div class="activity-item" style="animation-delay: ${index * 0.1}s">
                <div class="activity-indicator"></div>
                <div class="activity-content">
                    <div class="activity-text">${activity.message}</div>
                    <div class="activity-time">${timeAgo}</div>
                </div>
            </div>
        `;
    }).join('');
}

// Get Time Ago
function getTimeAgo(date) {
    const seconds = Math.floor((new Date() - new Date(date)) / 1000);
    
    if (seconds < 60) return 'Just now';
    if (seconds < 3600) return `${Math.floor(seconds / 60)} minutes ago`;
    if (seconds < 86400) return `${Math.floor(seconds / 3600)} hours ago`;
    return `${Math.floor(seconds / 86400)} days ago`;
}

// Notification System
function showNotification(message, type = 'success') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: var(--color-bg-elevated);
        border: 2px solid var(--color-accent-${type === 'success' ? 'secondary' : type === 'warning' ? 'warning' : 'danger'});
        color: var(--color-text-primary);
        padding: 1rem 1.5rem;
        border-radius: 4px;
        box-shadow: var(--shadow-lg);
        z-index: 1000;
        animation: slideInRight 0.3s ease;
        max-width: 300px;
    `;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Local Storage
function saveToLocalStorage() {
    try {
        localStorage.setItem('inventory', JSON.stringify(inventory));
        localStorage.setItem('activityLog', JSON.stringify(activityLog));
        localStorage.setItem('nextId', nextId.toString());
    } catch (error) {
        console.error('Error saving to localStorage:', error);
    }
}

function loadFromLocalStorage() {
    try {
        const savedInventory = localStorage.getItem('inventory');
        const savedActivity = localStorage.getItem('activityLog');
        const savedNextId = localStorage.getItem('nextId');
        
        if (savedInventory) {
            inventory = JSON.parse(savedInventory);
        }
        
        if (savedActivity) {
            activityLog = JSON.parse(savedActivity);
        }
        
        if (savedNextId) {
            nextId = parseInt(savedNextId);
        }
        
        if (inventory.length > 0) {
            addActivity('Data loaded from storage');
        }
    } catch (error) {
        console.error('Error loading from localStorage:', error);
    }
}

// Add notification animations to CSS dynamically
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Export functions to global scope for inline onclick handlers
window.editItem = editItem;
window.deleteItem = deleteItem;

console.log('InventoryOS v1.0 - Ready');