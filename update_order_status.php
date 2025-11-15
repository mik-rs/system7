<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in and is staff or admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['order_id']) || !isset($data['status'])) {
    echo json_encode(['success' => false, 'message' => 'Order ID and status are required']);
    exit;
}

$order_id = $data['order_id'];
$new_status = $data['status'];

// Validate status
$valid_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'rejected'];
if (!in_array($new_status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

try {
    // Get current order status
    $stmt = $conn->prepare("SELECT status, order_number FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Order not found');
    }
    
    $order = $result->fetch_assoc();
    $current_status = $order['status'];
    $order_number = $order['order_number'];
    
    // Validate status transition
    $allowed_transitions = [
        'pending' => ['processing', 'rejected'],
        'processing' => ['shipped', 'rejected'],
        'shipped' => ['delivered'],
        'delivered' => [],
        'cancelled' => [],
        'rejected' => []
    ];
    
    if (!in_array($new_status, $allowed_transitions[$current_status])) {
        throw new Exception("Cannot change status from {$current_status} to {$new_status}");
    }
    
    // Update order status
    if ($new_status === 'delivered') {
        // Set delivered_at timestamp when order is marked as delivered
        $stmt = $conn->prepare("UPDATE orders SET status = ?, delivered_at = NOW(), updated_at = NOW() WHERE id = ?");
    } else {
        $stmt = $conn->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
    }
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => "Order {$order_number} status updated to {$new_status}",
        'new_status' => $new_status
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
