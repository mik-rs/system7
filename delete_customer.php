<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in and is admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Access denied. Admin only.']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'Customer ID is required']);
    exit;
}

$id = $data['id'];

try {
    // Start transaction
    $conn->begin_transaction();
    
    // Check if customer exists
    $stmt = $conn->prepare("SELECT id, role FROM userinfo WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Customer not found');
    }
    
    $user = $result->fetch_assoc();
    
    // Make sure it's a customer account
    if ($user['role'] !== 'customer') {
        throw new Exception('This account is not a customer account');
    }
    
    // Delete related order items first
    $stmt = $conn->prepare("DELETE oi FROM order_items oi INNER JOIN orders o ON oi.order_id = o.id WHERE o.user_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    // Delete orders
    $stmt = $conn->prepare("DELETE FROM orders WHERE user_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    // Delete from user_profiles
    $stmt = $conn->prepare("DELETE FROM user_profiles WHERE user_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    // Delete from userinfo
    $stmt = $conn->prepare("DELETE FROM userinfo WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Customer and all related data removed successfully'
    ]);
    
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
