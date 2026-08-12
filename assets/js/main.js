// =============================================
// BhaloBuy - User Panel JavaScript
// =============================================

// Add to Cart (AJAX)
function addToCart(productId, btn) {
    const qtyInput = document.getElementById('product_qty');
    const quantity = qtyInput ? parseInt(qtyInput.value) : 1;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> যোগ হচ্ছে...';
    
    fetch(BASE_URL + '/api/cart.php?action=add&product_id=' + productId + '&quantity=' + quantity, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartCount(data.cart_count);
            showToast('প্রোডাক্ট কার্টে যোগ হয়েছে!', 'success');
        } else {
            showToast(data.message || 'সমস্যা হয়েছে', 'error');
        }
    })
    .catch(() => showToast('সমস্যা হয়েছে', 'error'))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = btn.dataset.text || '<i class="fas fa-cart-plus"></i> কার্টে যোগ করুন';
    });
}

// Update Cart Count in Header
function updateCartCount(count) {
    const badge = document.querySelector('.cart-count');
    if (badge) {
        badge.textContent = count;
    } else if (count > 0) {
        const cartIcon = document.querySelector('.cart-icon');
        if (cartIcon) {
            const span = document.createElement('span');
            span.className = 'cart-count';
            span.textContent = count;
            cartIcon.appendChild(span);
        }
    }
}

// Toast Notification
function showToast(message, type) {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position:fixed;top:20px;right:20px;z-index:9999;
        padding:14px 24px;border-radius:10px;color:#fff;
        font-family:'Noto Sans Bengali',sans-serif;font-size:14px;
        box-shadow:0 4px 20px rgba(0,0,0,0.2);
        animation:slideInRight 0.3s ease;
    `;
    
    toast.style.background = type === 'success' ? '#27ae60' : '#e74c3c';
    toast.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check' : 'exclamation') + '-circle"></i> ' + message;
    
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Slider Auto-play
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dots span');
    
    if (slides.length > 0) {
        let currentSlide = 0;
        
        function showSlide(index) {
            slides.forEach(s => s.classList.remove('active'));
            dots.forEach(d => d.classList.remove('active'));
            slides[index].classList.add('active');
            dots[index].classList.add('active');
            currentSlide = index;
        }
        
        // Auto-play
        setInterval(() => {
            showSlide((currentSlide + 1) % slides.length);
        }, 5000);
        
        // Dot click
        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => showSlide(i));
        });
    }
    
    // Product thumbnail click
    const thumbs = document.querySelectorAll('.product-thumbnails img');
    const mainImg = document.getElementById('mainProductImage');
    
    thumbs.forEach(thumb => {
        thumb.addEventListener('click', function() {
            mainImg.src = this.src;
            thumbs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Auto-hide flash
    const alert = document.querySelector('.site-alert');
    if (alert) {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    }
});

// Quantity controls
function changeQty(inputId, delta) {
    const input = document.getElementById(inputId);
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > parseInt(input.max || 999)) val = parseInt(input.max || 999);
    input.value = val;
}

// Tab switching
function switchTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
    event.target.classList.add('active');
}

// Delivery area change handler
function handleAreaChange(radio) {
    const chargeEl = document.getElementById('deliveryCharge');
    const totalEl = document.getElementById('totalAmount');
    const subtotal = parseFloat(document.getElementById('subtotalValue').value);
    const charge = parseFloat(radio.dataset.charge);
    
    chargeEl.textContent = charge > 0 ? '৳' + charge.toLocaleString() : 'ফ্রি';
    totalEl.textContent = '৳' + (subtotal + charge).toLocaleString();
}

// Coupon apply
function applyCoupon() {
    const code = document.getElementById('couponCode').value;
    if (!code) return;
    
    fetch(BASE_URL + '/api/cart.php?action=apply_coupon&code=' + encodeURIComponent(code))
    .then(r => r.json())
    .then(data => {
        if (data.valid) {
            document.getElementById('discountRow').style.display = 'flex';
            document.getElementById('discountAmount').textContent = '-৳' + data.discount.toLocaleString();
            showToast('কুপন প্রয়োগ হয়েছে!', 'success');
        } else {
            showToast(data.message, 'error');
        }
    });
}

// Search suggestions (basic)
const searchInput = document.querySelector('.search-form input');
if (searchInput) {
    searchInput.addEventListener('focus', function() {
        this.parentElement.style.borderColor = 'var(--primary)';
    });
    searchInput.addEventListener('blur', function() {
        this.parentElement.style.borderColor = 'var(--primary)';
    });
}
