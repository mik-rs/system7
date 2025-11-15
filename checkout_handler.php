<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;

if (!$is_logged_in) {
    echo json_encode(['success' => false, 'message' => 'Please log in to checkout']);
    exit;
}

// Get cart data
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty']);
    exit;
}

try {
    // Start transaction
    $conn->begin_transaction();
    
    // Get user info - with validation
    if (!isset($_SESSION['id']) || !isset($_SESSION['email'])) {
        throw new Exception('User session data not found. Please log in again.');
    }
    
    $user_id = $_SESSION['id'];
    $user_email = $_SESSION['email'];
    
    // Get user's phone number from userinfo table
    $stmt = $conn->prepare("SELECT contact FROM userinfo WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('User not found.');
    }
    
    $user_data = $result->fetch_assoc();
    $phone = $user_data['contact'];
    
    // Get user's profile information
    $stmt = $conn->prepare("SELECT first_name, last_name, address FROM user_profiles WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Please complete your profile (First Name, Last Name, and Address) before checkout.');
    }
    
    $profile = $result->fetch_assoc();
    $first_name = $profile['first_name'];
    $last_name = $profile['last_name'];
    $address = $profile['address'];
    
    // Validate profile fields are not empty
    if (empty($first_name) || empty($last_name) || empty($address)) {
        throw new Exception('Please complete your profile (First Name, Last Name, and Address) before checkout.');
    }
    
    // Calculate total
    $total_amount = 0;
    foreach ($cart as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }
    
    // Generate order number
    $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
    
    // Insert order with customer details
    $stmt = $conn->prepare("INSERT INTO orders (order_number, user_id, user_email, first_name, last_name, phone, address, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sisssssd", $order_number, $user_id, $user_email, $first_name, $last_name, $phone, $address, $total_amount);
    $stmt->execute();
    
    $order_id = $conn->insert_id;
    
    // Insert order items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, product_price, quantity, subtotal) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($cart as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $stmt->bind_param("isdid", $order_id, $item['name'], $item['price'], $item['quantity'], $subtotal);
        $stmt->execute();
    }
    
    // Commit transaction
    $conn->commit();
    
    // Clear cart
    $_SESSION['cart'] = [];
    
    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully!',
        'order_number' => $order_number,
        'order_id' => $order_id
    ]);
    
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error placing order: ' . $e->getMessage()]);
}

$conn->close();
