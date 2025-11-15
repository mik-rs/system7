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

if (!isset($data['stock_id']) || !isset($data['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Stock ID and quantity are required']);
    exit;
}

$stock_id = intval($data['stock_id']);
$quantity = intval($data['quantity']);

if ($quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Quantity must be greater than 0']);
    exit;
}

try {
    // First, get current stock to validate
    $stmt = $conn->prepare("SELECT current_stock, added_stock FROM stocks WHERE id = ?");
    $stmt->bind_param("i", $stock_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Stock not found']);
        exit;
    }
    
    $stock = $result->fetch_assoc();
    $current_stock = $stock['current_stock'];
    $added_stock = $stock['added_stock'];
    
    // Check if we have enough stock to remove
    if ($current_stock < $quantity) {
        echo json_encode([
            'success' => false,
            'message' => "Cannot remove $quantity items. Only $current_stock items in stock."
        ]);
        exit;
    }
    
    // Calculate how much to deduct from added_stock
    $deduct_from_added = min($quantity, $added_stock);
    
    // Update stock - remove from current_stock and added_stock
    $stmt = $conn->prepare("
        UPDATE stocks 
        SET 
            current_stock = current_stock - ?,
            added_stock = added_stock - ?,
            updated_at = NOW()
        WHERE id = ?
    ");
    
    $stmt->bind_param("iii", $quantity, $deduct_from_added, $stock_id);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Stock removed successfully'
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
