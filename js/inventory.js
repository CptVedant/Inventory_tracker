function addProduct() {
    const productName = document.getElementById('productName').value;
    const quantity = document.getElementById('quantity').value;
    const price = document.getElementById('price').value;


    fetch('php/add_product.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `product_name=${encodeURIComponent(productName)}&quantity=${encodeURIComponent(quantity)}&price=${encodeURIComponent(price)}`
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('feedback').textContent = data.trim();
        if (data.trim() !== 'Product Added Successfully') return;
        document.getElementById('productName').value = '';
        document.getElementById('quantity').value = '';
        document.getElementById('price').value = '';
        loadProducts(); // Refresh list automatically
    });
}

function loadProducts() {
    fetch('php/fetch_products.php')
    .then(response => response.text())
    .then(data => {
        document.getElementById('inventoryList').innerHTML = data;
    });
}

// Toggle between viewing and editing a product card
function toggleEdit(id) {
    const viewDiv = document.getElementById(`view-mode-${id}`);
    const editDiv = document.getElementById(`edit-mode-${id}`);
    
    if (viewDiv.style.display === "none") {
        viewDiv.style.display = "block";
        editDiv.style.display = "none";
    } else {
        viewDiv.style.display = "none";
        editDiv.style.display = "block";
    }
}

// Send updated data to the backend via AJAX
function updateProduct(id) {
    const updatedName = document.getElementById(`edit-name-${id}`).value;
    const updatedQty = document.getElementById(`edit-qty-${id}`).value;
    const updatedPrice = document.getElementById(`edit-price-${id}`).value;

    fetch('php/update_product.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `id=${id}&product_name=${encodeURIComponent(updatedName)}&quantity=${encodeURIComponent(updatedQty)}&price=${encodeURIComponent(updatedPrice)}`
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('feedback').textContent = data.trim();
        loadProducts(); // Reload inventory automatically to display changes
    });
}

// Send a deletion instruction to the backend via AJAX
function deleteProduct(id) {
    if (confirm("Permanently delete this product?")) {
        fetch('php/delete_product.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id=${id}`
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('feedback').textContent = data.trim();
            loadProducts(); // Reload list instantly
        });
    }
}

window.onload = loadProducts;
