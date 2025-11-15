<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Please login to make a reservation']);
    exit;
}

// Check if user is a customer
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'customer') {
    echo json_encode(['success' => false, 'message' => 'Only customers can make reservations']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['product_name']) || !isset($data['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Product name and quantity are required']);
    exit;
}

$user_id = $_SESSION['id'];
$product_name = $data['product_name'];
$quantity = intval($data['quantity']);

if ($quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Quantity must be greater than 0']);
    exit;
}

try {
    // Get stock information for this product
    $stmt = $conn->prepare("
        SELECT psm.stock_id, s.product_name, s.unit_size, s.current_stock
        FROM product_stock_mapping psm
        LEFT JOIN stocks s ON psm.stock_id = s.id
        WHERE psm.product_name = ?
    ");
    $stmt->bind_param("s", $product_name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    $stock = $result->fetch_assoc();
    $stock_id = $stock['stock_id'];
    $stock_product_name = $stock['product_name'];
    $unit_size = $stock['unit_size'];
    $current_stock = $stock['current_stock'];
    
    // Check if product is out of stock
    if ($current_stock > 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Product is currently in stock. Please add to cart instead.'
        ]);
        exit;
    }
    
    // Check if user already has a pending reservation for this product
    $stmt = $conn->prepare("
        SELECT id FROM reservations 
        WHERE user_id = ? AND stock_id = ? AND status = 'pending'
    ");
    $stmt->bind_param("ii", $user_id, $stock_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'You already have a pending reservation for this product'
        ]);
        exit;
    }
    
    // Create reservation
    $stmt = $conn->prepare("
        INSERT INTO reservations (user_id, stock_id, product_name, unit_size, quantity, status)
        VALUES (?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->bind_param("iissi", $user_id, $stock_id, $stock_product_name, $unit_size, $quantity);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Reservation created successfully! We will notify you when the product is back in stock.'
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
