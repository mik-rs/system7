<?php
session_start();

// Check if user is logged in
$is_logged_in = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get request data
$action = $_POST['action'] ?? '';

// Response array
$response = ['success' => false, 'message' => '', 'cart' => [], 'require_login' => false];

switch ($action) {
    case 'add':
        // Check if user is logged in before allowing add to cart
        if (!$is_logged_in) {
            $response['require_login'] = true;
            $response['message'] = 'Please log in to add items to cart';
            break;
        }
        
        $productName = $_POST['product_name'] ?? '';
        $productPrice = floatval($_POST['product_price'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 1);
        $productImage = $_POST['product_image'] ?? '';
        
        if (!empty($productName) && $productPrice > 0 && $quantity > 0) {
            $productId = strtolower(str_replace(' ', '_', $productName));
            
            // Check if product already exists in cart
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$productId] = [
                    'name' => $productName,
                    'price' => $productPrice,
                    'quantity' => $quantity,
                    'image' => $productImage
                ];
            }
            
            $response['success'] = true;
            $response['message'] = 'Product added to cart';
        } else {
            $response['message'] = 'Invalid product data';
        }
        break;
        
    case 'update':
        $productId = $_POST['product_id'] ?? '';
        $quantity = intval($_POST['quantity'] ?? 0);
        
        if (isset($_SESSION['cart'][$productId])) {
            if ($quantity > 0) {
                $_SESSION['cart'][$productId]['quantity'] = $quantity;
                $response['success'] = true;
                $response['message'] = 'Cart updated';
            } else {
                unset($_SESSION['cart'][$productId]);
                $response['success'] = true;
                $response['message'] = 'Item removed from cart';
            }
        } else {
            $response['message'] = 'Product not found in cart';
        }
        break;
        
    case 'remove':
        $productId = $_POST['product_id'] ?? '';
        
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            $response['success'] = true;
            $response['message'] = 'Item removed from cart';
        } else {
            $response['message'] = 'Product not found in cart';
        }
        break;
        
    case 'get':
        $response['success'] = true;
        break;
        
    case 'clear':
        $_SESSION['cart'] = [];
        $response['success'] = true;
        $response['message'] = 'Cart cleared';
        break;
        
    default:
        $response['message'] = 'Invalid action';
}

// Add cart data to response
$response['cart'] = $_SESSION['cart'];
$response['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
$response['cart_total'] = array_sum(array_map(function($item) {
    return $item['price'] * $item['quantity'];
}, $_SESSION['cart']));

header('Content-Type: application/json');
echo json_encode($response);
