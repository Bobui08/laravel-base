import './bootstrap';

console.log('Frontend App loaded');

document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    const quickViewButtons = document.querySelectorAll('[data-bs-toggle="modal"][data-product-id]');
    quickViewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            console.log('Quick view product:', productId);
        });
    });

    // Add to cart
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            console.log('Add to cart:', productId);
            // Handle add to cart via AJAX
        });
    });

    // Search with debounce
    const searchInput = document.querySelector('#search-input');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const query = this.value;
                if (query.length >= 3) {
                    console.log('Search for:', query);
                    // Perform search via AJAX
                }
            }, 500);
        });
    }
});
