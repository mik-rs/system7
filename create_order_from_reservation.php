<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in as customer
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['success' => false, 'message' => 'Only customers can create orders']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['reservation_id'])) {
    echo json_encode(['success' => false, 'message' => 'Reservation ID is required']);
    exit;
}

$reservation_id = intval($data['reservation_id']);
$user_id = $_SESSION['id'];

try {
    // Get reservation details
    $stmt = $conn->prepare("
        SELECT r.*, s.current_stock, s.product_name as stock_product_name
        FROM reservations r
        LEFT JOIN stocks s ON r.stock_id = s.id
        WHERE r.id = ? AND r.user_id = ? AND r.status = 'pending'
    ");
    $stmt->bind_param("ii", $reservation_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Reservation not found or already processed'
        ]);
        exit;
    }
    
    $reservation = $result->fetch_assoc();
    
    // Check if stock is available
    if ($reservation['current_stock'] < $reservation['quantity']) {
        echo json_encode([
            'success' => false,
            'message' => 'Insufficient stock. Current stock: ' . $reservation['current_stock']
        ]);
        exit;
    }
    
    // Get user profile for address
    $stmt = $conn->prepare("SELECT * FROM userinfo WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_result = $stmt->get_result();
    $user = $user_result->fetch_assoc();
    
    // Calculate price based on product (you may want to store prices in database)
    $prices = [
        'SLIM BOTTLE' => 30,
        'SLIM GALLON' => 35,
        'LARGE BOTTLE' => 40,
        'ROUND GALLON' => 45
    ];
    
    $product_name = $reservation['product_name'];
    $unit_price = $prices[$product_name] ?? 30; // Default price
    $quantity = $reservation['quantity'];
    $total_amount = $unit_price * $quantity;
    
    // Generate order ID
    $order_id = 'ORD-' . date('Ymd') . substr(uniqid(), -6);
    
    // Get customer email and name
    $customer_email = $user['email'] ?? $_SESSION['email'];
    $customer_name = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
    if (empty($customer_name)) {
        $customer_name = $customer_email;
    }
    
    // Get delivery address
    $address = $user['address'] ?? 'No address provided';
    
    // Create order
    $stmt = $conn->prepare("
        INSERT INTO orders (
            order_id, 
            customer_email, 
            customer_name, 
            product_name, 
            quantity, 
            total_amount, 
            status,
            address,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, NOW())
    ");
    $stmt->bind_param(
        "ssssiis",
        $order_id,
        $customer_email,
        $customer_name,
        $product_name,
        $quantity,
        $total_amount,
        $address
    );
    $stmt->execute();
    
    // Update stock (decrease by quantity ordered)
    $stmt = $conn->prepare("
        UPDATE stocks 
        SET current_stock = current_stock - ?,
            total_orders = total_orders + 1
        WHERE id = ?
    ");
    $stmt->bind_param("ii", $quantity, $reservation['stock_id']);
    $stmt->execute();
    
    // Mark reservation as fulfilled
    $stmt = $conn->prepare("
        UPDATE reservations 
        SET status = 'fulfilled', 
            fulfilled_at = NOW(),
            notes = CONCAT(COALESCE(notes, ''), ' Converted to order: ', ?)
        WHERE id = ?
    ");
    $stmt->bind_param("si", $order_id, $reservation_id);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Order created successfully from reservation!',
        'order_id' => $order_id,
        'total_amount' => $total_amount
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
