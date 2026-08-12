// =============================================
// BhaloBuy Admin Panel JavaScript
// =============================================

// Sidebar Toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('open');
}

// Close sidebar on outside click (mobile)
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.querySelector('.menu-toggle');
    
    if (sidebar && sidebar.classList.contains('open')) {
        if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    }
});

// Profile Menu Toggle
function toggleProfileMenu() {
    const menu = document.getElementById('profileMenu');
    menu.classList.toggle('show');
}

// Close profile menu on outside click
document.addEventListener('click', function(e) {
    const profile = document.querySelector('.admin-profile');
    const menu = document.getElementById('profileMenu');
    
    if (profile && menu && !profile.contains(e.target)) {
        menu.classList.remove('show');
    }
});

// Auto-hide flash messages
document.addEventListener('DOMContentLoaded', function() {
    const flash = document.getElementById('flashMessage');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transition = 'opacity 0.5s';
            setTimeout(() => flash.remove(), 500);
        }, 4000);
    }
});

// Confirm Delete
function confirmDelete(message) {
    return confirm(message || 'আপনি কি নিশ্চিত যে এটি মুছে ফেলতে চান?');
}

// Image Preview
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Select All Checkboxes
function toggleSelectAll(source, name) {
    const checkboxes = document.querySelectorAll('input[name="' + name + '[]"]');
    checkboxes.forEach(cb => cb.checked = source.checked);
}

// Bulk Actions
function getSelectedIds(name) {
    const checked = document.querySelectorAll('input[name="' + name + '[]"]:checked');
    return Array.from(checked).map(cb => cb.value);
}

// Format number as Bangladeshi currency
function formatBDT(amount) {
    return '৳' + Number(amount).toLocaleString('en-IN');
}

// Sweet Alert-like confirm dialog
function showConfirm(title, text, callback) {
    const overlay = document.createElement('div');
    overlay.style.cssText = 'position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;';
    
    overlay.innerHTML = `
        <div style="background:#fff;border-radius:16px;padding:30px;max-width:400px;width:90%;text-align:center;">
            <i class="fas fa-exclamation-triangle" style="font-size:48px;color:#f39c12;margin-bottom:16px;"></i>
            <h3 style="margin-bottom:8px;font-size:18px;">${title}</h3>
            <p style="color:#666;margin-bottom:24px;font-size:14px;">${text}</p>
            <div style="display:flex;gap:10px;justify-content:center;">
                <button id="confirmNo" style="padding:10px 24px;border:1px solid #ddd;border-radius:8px;background:#fff;cursor:pointer;font-family:inherit;">বাতিল</button>
                <button id="confirmYes" style="padding:10px 24px;border:none;border-radius:8px;background:#e74c3c;color:#fff;cursor:pointer;font-family:inherit;">হ্যাঁ, করুন</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(overlay);
    
    overlay.querySelector('#confirmYes').onclick = function() {
        overlay.remove();
        if (callback) callback();
    };
    
    overlay.querySelector('#confirmNo').onclick = function() {
        overlay.remove();
    };
}

// AJAX helper
async function ajaxRequest(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    };
    
    if (data) {
        if (data instanceof FormData) {
            options.body = data;
        } else {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }
    }
    
    const response = await fetch(url, options);
    return response.json();
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showToast('কপি করা হয়েছে!', 'success');
    });
}

// Simple toast notification
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed; top: 20px; right: 20px; z-index: 9999;
        padding: 14px 24px; border-radius: 8px; color: #fff;
        font-family: 'Noto Sans Bengali', sans-serif; font-size: 14px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        animation: slideIn 0.3s ease;
    `;
    
    const colors = {
        success: '#27ae60',
        danger: '#e74c3c',
        warning: '#f39c12',
        info: '#3498db'
    };
    
    toast.style.background = colors[type] || colors.info;
    toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'info'}-circle"></i> ${message}`;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Slug generator
function generateSlug(text) {
    return text
        .toLowerCase()
        .replace(/[^\w\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim();
}

// Auto-generate slug from name
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.querySelector('input[name="name"]');
    const slugInput = document.querySelector('input[name="slug"]');
    
    if (nameInput && slugInput) {
        nameInput.addEventListener('input', function() {
            if (!slugInput.dataset.manual) {
                slugInput.value = generateSlug(this.value);
            }
        });
        
        slugInput.addEventListener('input', function() {
            this.dataset.manual = 'true';
        });
    }
});

// Print element
function printElement(id) {
    const element = document.getElementById(id);
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Print</title>');
    printWindow.document.write('<style>body{font-family:sans-serif;padding:20px;}table{width:100%;border-collapse:collapse;}th,td{padding:8px;border:1px solid #ddd;text-align:left;}</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(element.innerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}
