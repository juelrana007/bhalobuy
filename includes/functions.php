<?php
// =============================================
// BhaloBuy - Core Functions
// =============================================

require_once __DIR__ . '/config.php';

// =============================================
// Product Functions
// =============================================

function getProducts($filters = [], $limit = 20, $offset = 0) {
    global $pdo;
    
    $where = ["p.is_active = 1"];
    $params = [];
    
    if (!empty($filters['category_id'])) {
        $where[] = "p.category_id = ?";
        $params[] = $filters['category_id'];
    }
    
    if (!empty($filters['brand_id'])) {
        $where[] = "p.brand_id = ?";
        $params[] = $filters['brand_id'];
    }
    
    if (!empty($filters['featured'])) {
        $where[] = "p.is_featured = 1";
    }
    
    if (!empty($filters['new'])) {
        $where[] = "p.is_new = 1";
    }
    
    if (!empty($filters['hot'])) {
        $where[] = "p.is_hot = 1";
    }
    
    if (!empty($filters['search'])) {
        $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
        $search = "%{$filters['search']}%";
        $params[] = $search;
        $params[] = $search;
    }
    
    if (!empty($filters['min_price'])) {
        $where[] = "COALESCE(p.sale_price, p.price) >= ?";
        $params[] = $filters['min_price'];
    }
    
    if (!empty($filters['max_price'])) {
        $where[] = "COALESCE(p.sale_price, p.price) <= ?";
        $params[] = $filters['max_price'];
    }
    
    if (!empty($filters['in_stock'])) {
        $where[] = "p.stock > 0";
    }
    
    $orderBy = "p.created_at DESC";
    if (!empty($filters['sort'])) {
        switch ($filters['sort']) {
            case 'price_low': $orderBy = "COALESCE(p.sale_price, p.price) ASC"; break;
            case 'price_high': $orderBy = "COALESCE(p.sale_price, p.price) DESC"; break;
            case 'popular': $orderBy = "p.sales_count DESC"; break;
            case 'rating': $orderBy = "p.views DESC"; break;
            case 'newest': $orderBy = "p.created_at DESC"; break;
        }
    }
    
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE " . implode(' AND ', $where) . " 
            ORDER BY {$orderBy} 
            LIMIT {$limit} OFFSET {$offset}";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name, b.name as brand_name 
                           FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           LEFT JOIN brands b ON p.brand_id = b.id 
                           WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getProductBySlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name, b.name as brand_name 
                           FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           LEFT JOIN brands b ON p.brand_id = b.id 
                           WHERE p.slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getProductImage($product) {
    if (!empty($product['image']) && file_exists(UPLOAD_PATH . 'products/' . $product['image'])) {
        return UPLOAD_URL . 'products/' . $product['image'];
    }
    return BASE_URL . '/assets/images/no-product.png';
}

function getDiscountPercent($price, $salePrice) {
    if (!$salePrice || $salePrice >= $price) return 0;
    return round((($price - $salePrice) / $price) * 100);
}

function getProductRating($productId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE product_id = ? AND is_approved = 1");
    $stmt->execute([$productId]);
    return $stmt->fetch();
}

// =============================================
// Category Functions
// =============================================

function getCategories($parentOnly = true) {
    global $pdo;
    $where = $parentOnly ? "WHERE parent_id IS NULL AND is_active = 1" : "WHERE is_active = 1";
    $stmt = $pdo->query("SELECT * FROM categories {$where} ORDER BY sort_order ASC, name ASC");
    return $stmt->fetchAll();
}

function getCategoryById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getSubCategories($parentId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE parent_id = ? AND is_active = 1 ORDER BY sort_order ASC");
    $stmt->execute([$parentId]);
    return $stmt->fetchAll();
}

function getCategoryProductCount($categoryId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ? AND is_active = 1");
    $stmt->execute([$categoryId]);
    return $stmt->fetchColumn();
}

// =============================================
// Order Functions
// =============================================

function getOrderStatusBangla($status) {
    $statuses = [
        'pending' => 'পেন্ডিং',
        'confirmed' => 'কনফার্মড',
        'processing' => 'প্রসেসিং',
        'shipped' => 'শিপড',
        'delivered' => 'ডেলিভার্ড',
        'cancelled' => 'বাতিল',
        'returned' => 'রিটার্ন'
    ];
    return $statuses[$status] ?? $status;
}

function getOrderStatusColor($status) {
    $colors = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'processing' => 'primary',
        'shipped' => 'secondary',
        'delivered' => 'success',
        'cancelled' => 'danger',
        'returned' => 'dark'
    ];
    return $colors[$status] ?? 'secondary';
}

function getPaymentMethodBangla($method) {
    $methods = [
        'cod' => 'ক্যাশ অন ডেলিভারি',
        'bkash' => 'বিকাশ',
        'nagad' => 'নগদ',
        'rocket' => 'রকেট',
        'card' => 'কার্ড'
    ];
    return $methods[$method] ?? $method;
}

// =============================================
// Cart Functions
// =============================================

function getCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

function addToCart($productId, $quantity = 1, $variant = null) {
    $cart = getCart();
    $key = $productId . ($variant ? "_{$variant}" : '');
    
    if (isset($cart[$key])) {
        $cart[$key]['quantity'] += $quantity;
    } else {
        $product = getProductById($productId);
        if (!$product) return false;
        
        $cart[$key] = [
            'product_id' => $productId,
            'name' => $product['name'],
            'price' => $product['sale_price'] ?: $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity,
            'variant' => $variant,
            'stock' => $product['stock']
        ];
    }
    
    $_SESSION['cart'] = $cart;
    return true;
}

function removeFromCart($key) {
    $cart = getCart();
    unset($cart[$key]);
    $_SESSION['cart'] = $cart;
}

function updateCartQuantity($key, $quantity) {
    $cart = getCart();
    if (isset($cart[$key])) {
        if ($quantity <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['quantity'] = $quantity;
        }
    }
    $_SESSION['cart'] = $cart;
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function getCartTotal() {
    $cart = getCart();
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function getCartCount() {
    $cart = getCart();
    $count = 0;
    foreach ($cart as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function calculateDeliveryCharge($area, $subtotal = 0) {
    $freeMin = (float) getSetting('free_delivery_min_amount', 1000);
    if ($subtotal >= $freeMin && $freeMin > 0) {
        return 0;
    }
    
    if ($area === 'inside_dhaka') {
        return (float) getSetting('delivery_charge_inside_dhaka', 60);
    }
    return (float) getSetting('delivery_charge_outside_dhaka', 120);
}

// =============================================
// Wishlist Functions
// =============================================

function isInWishlist($customerId, $productId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM wishlists WHERE customer_id = ? AND product_id = ?");
    $stmt->execute([$customerId, $productId]);
    return $stmt->fetchColumn() > 0;
}

// =============================================
// Review Functions
// =============================================

function getApprovedReviews($productId, $limit = 10) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM reviews WHERE product_id = ? AND is_approved = 1 ORDER BY created_at DESC LIMIT ?");
    $stmt->execute([$productId, $limit]);
    return $stmt->fetchAll();
}

// =============================================
// Slider Functions
// =============================================

function getActiveSliders() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM sliders WHERE is_active = 1 ORDER BY sort_order ASC");
    return $stmt->fetchAll();
}

// =============================================
// Coupon Functions
// =============================================

function validateCoupon($code, $subtotal) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1");
    $stmt->execute([$code]);
    $coupon = $stmt->fetch();
    
    if (!$coupon) return ['valid' => false, 'message' => 'কুপন কোড সঠিক নয়'];
    
    if ($coupon['start_date'] && strtotime($coupon['start_date']) > time()) {
        return ['valid' => false, 'message' => 'কুপন এখনো সক্রিয় হয়নি'];
    }
    
    if ($coupon['end_date'] && strtotime($coupon['end_date']) < time()) {
        return ['valid' => false, 'message' => 'কুপনের মেয়াদ শেষ হয়ে গেছে'];
    }
    
    if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
        return ['valid' => false, 'message' => 'কুপনের ব্যবহার সীমা শেষ'];
    }
    
    if ($coupon['min_order_amount'] && $subtotal < $coupon['min_order_amount']) {
        return ['valid' => false, 'message' => "ন্যূনতম অর্ডার " . formatPrice($coupon['min_order_amount'])];
    }
    
    $discount = 0;
    if ($coupon['type'] === 'percentage') {
        $discount = ($subtotal * $coupon['value']) / 100;
        if ($coupon['max_discount'] && $discount > $coupon['max_discount']) {
            $discount = $coupon['max_discount'];
        }
    } else {
        $discount = $coupon['value'];
    }
    
    return ['valid' => true, 'discount' => $discount, 'coupon' => $coupon];
}

// =============================================
// Dashboard Stats (for Admin)
// =============================================

function getDashboardStats() {
    global $pdo;
    
    $stats = [];
    
    // Total Orders
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $stats['total_orders'] = $stmt->fetchColumn();
    
    // Today's Orders
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()");
    $stats['today_orders'] = $stmt->fetchColumn();
    
    // Total Revenue
    $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE order_status != 'cancelled'");
    $stats['total_revenue'] = $stmt->fetchColumn();
    
    // Today's Revenue
    $stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE DATE(created_at) = CURDATE() AND order_status != 'cancelled'");
    $stats['today_revenue'] = $stmt->fetchColumn();
    
    // Total Products
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $stats['total_products'] = $stmt->fetchColumn();
    
    // Total Customers
    $stmt = $pdo->query("SELECT COUNT(*) FROM customers");
    $stats['total_customers'] = $stmt->fetchColumn();
    
    // Pending Orders
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'");
    $stats['pending_orders'] = $stmt->fetchColumn();
    
    // Low Stock Products
    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE stock <= min_stock_alert AND is_active = 1");
    $stats['low_stock'] = $stmt->fetchColumn();
    
    // Monthly Revenue (last 6 months)
    $stmt = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as revenue 
                          FROM orders WHERE order_status != 'cancelled' AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
                          GROUP BY month ORDER BY month");
    $stats['monthly_revenue'] = $stmt->fetchAll();
    
    // Recent Orders
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
    $stats['recent_orders'] = $stmt->fetchAll();
    
    // Top Products
    $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id 
                          WHERE p.is_active = 1 ORDER BY p.sales_count DESC LIMIT 5");
    $stats['top_products'] = $stmt->fetchAll();
    
    return $stats;
}

// =============================================
// Activity Log
// =============================================

function logActivity($action, $description = '') {
    global $pdo;
    $adminId = $_SESSION['admin_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $stmt = $pdo->prepare("INSERT INTO activity_log (admin_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$adminId, $action, $description, $ip]);
}
