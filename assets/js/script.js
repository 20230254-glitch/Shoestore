// Script for handling dynamic interactions
document.addEventListener('DOMContentLoaded', function() {
    // Confirm dialogs
    const deleteButtons = document.querySelectorAll('a[onclick*="confirm"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm(this.getAttribute('onclick').match(/'([^']*)'/)[1])) {
                e.preventDefault();
            }
        });
    });

    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Trim input values
            const inputs = this.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                input.value = input.value.trim();
            });
        });
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Format currency input
    const priceInputs = document.querySelectorAll('input[name="price"]');
    priceInputs.forEach(input => {
        input.addEventListener('change', function() {
            this.value = Math.round(this.value / 1000) * 1000;
        });
    });

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });

    // Handle quantity input in add to cart
    const quantityInputs = document.querySelectorAll('input[name="quantity"]');
    quantityInputs.forEach(input => {
        const maxQuantity = parseInt(input.getAttribute('max'));
        input.addEventListener('change', function() {
            if (this.value > maxQuantity) {
                this.value = maxQuantity;
                alert('Số lượng tối đa là ' + maxQuantity);
            }
            if (this.value < 1) {
                this.value = 1;
            }
        });
    });

    // Handle inline forms with select change
    const inlineForms = document.querySelectorAll('.inline-form select');
    inlineForms.forEach(select => {
        select.addEventListener('change', function() {
            if (confirm('Cập nhật trạng thái?')) {
                this.form.submit();
            }
        });
    });

    // Real-time cart summary update
    updateCartSummary();

    // Navbar toggle for mobile
    const navToggle = document.querySelector('.navbar-toggle');
    const navMenu = document.getElementById('navbarMenu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            const isOpen = navMenu.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }
});

// Function to update cart summary
function updateCartSummary() {
    const cartTable = document.querySelector('.cart-table');
    if (cartTable) {
        let total = 0;
        const rows = cartTable.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const priceCell = row.cells[1].textContent;
            const quantityCell = row.cells[2].textContent;
            const price = parseInt(priceCell.replace(/\D/g, ''));
            const quantity = parseInt(quantityCell);
            total += price * quantity;
        });

        // Update total in summary
        const summaryElement = document.querySelector('.cart-summary p strong');
        if (summaryElement) {
            const parentP = summaryElement.parentElement;
            const formatted = new Intl.NumberFormat('vi-VN').format(total) + ' đ';
            parentP.innerHTML = '<strong>Tổng Tiền:</strong> ' + formatted;
        }
    }
}

// Function to format number as currency
function formatCurrency(number) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND',
        minimumFractionDigits: 0
    }).format(number);
}

// Function to show notification
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = 'alert alert-' + type;
    notification.textContent = message;
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.transition = 'opacity 0.5s ease';
        notification.style.opacity = '0';
        setTimeout(() => {
            notification.remove();
        }, 500);
    }, 3000);
}
// Hero slider functionality
  document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".hero-slider .slide");
    let current = 0;

    if (slides.length <= 1) return;

    setInterval(() => {
        slides[current].classList.remove("active");
        current = (current + 1) % slides.length;
        slides[current].classList.add("active");
    }, 3000); // đổi ảnh mỗi 3 giây
});
/* SIZE */
document.querySelectorAll('.size-btn').forEach(b=>{
    b.onclick=()=>{
        document.querySelectorAll('.size-btn').forEach(x=>x.classList.remove('active'));
        b.classList.add('active');
        size.value=b.dataset.value;
    }
});
/* COLOR */
document.querySelectorAll('.color-btn').forEach(b=>{
    b.onclick=()=>{
        document.querySelectorAll('.color-btn').forEach(x=>x.classList.remove('active'));
        b.classList.add('active');
        color.value=b.dataset.value;
    }
});
// Export functions for use in HTML
window.formatCurrency = formatCurrency;
window.showNotification = showNotification;
