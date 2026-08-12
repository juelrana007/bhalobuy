<?php
// Cart API
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        $productId = (int) ($_GET['product_id'] ?? 0);
        $quantity = (int) ($_GET['quantity'] ?? 1);
        
        if ($productId > 0) {
            $result = addToCart($productId, $quantity);
            echo json_encode([
                'success' => $result,
                'cart_count' => getCartCount(),
                'cart_total' => getCartTotal(),
                'message' => $result ? 'কার্টে যোগ হয়েছে!' : 'প্রোডাক্ট পাওয়া যায়নি'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'ভুল প্রোডাক্ট']);
        }
        break;
    
    case 'remove':
        $key = $_GET['key'] ?? '';
        if ($key) {
            removeFromCart($key);
            echo json_encode(['success' => true, 'cart_count' => getCartCount()]);
        }
        break;
    
    case 'update':
        $key = $_GET['key'] ?? '';
        $qty = (int) ($_GET['quantity'] ?? 1);
        if ($key) {
            updateCartQuantity($key, $qty);
            echo json_encode(['success' => true, 'cart_count' => getCartCount(), 'cart_total' => getCartTotal()]);
        }
        break;
    
    case 'count':
        echo json_encode(['count' => getCartCount(), 'total' => getCartTotal()]);
        break;
    
    case 'apply_coupon':
        $code = $_GET['code'] ?? '';
        $result = validateCoupon($code, getCartTotal());
        echo json_encode($result);
        break;
    
    default:
        echo json_encode(['error' => 'Invalid action']);
}
