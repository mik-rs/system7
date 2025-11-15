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
    // Update stock - add to current_stock and added_stock
    $stmt = $conn->prepare("
        UPDATE stocks 
        SET 
            current_stock = current_stock + ?,
            added_stock = added_stock + ?,
            last_restocked = NOW(),
            updated_at = NOW()
        WHERE id = ?
    ");
    
    $stmt->bind_param("iii", $quantity, $quantity, $stock_id);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Stock added successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Stock not found or no changes made'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
