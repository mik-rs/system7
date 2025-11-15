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

try {
    // Get all stocks
    $stmt = $conn->prepare("
        SELECT 
            id,
            product_name,
            unit_size,
            current_stock,
            added_stock,
            last_restocked,
            total_orders,
            low_stock_threshold,
            created_at,
            updated_at
        FROM stocks
        ORDER BY product_name ASC
    ");
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $stocks = [];
    while ($row = $result->fetch_assoc()) {
        $stocks[] = $row;
    }
    
    // Calculate statistics
    $total_items = 0;
    $total_orders = 0;
    $low_stock_count = 0;
    $new_stock_count = 0;
    
    foreach ($stocks as $stock) {
        $total_items += $stock['current_stock'];
        $total_orders += $stock['total_orders'];
        
        if ($stock['current_stock'] <= $stock['low_stock_threshold']) {
            $low_stock_count++;
        }
        
        if ($stock['added_stock'] > 0) {
            $new_stock_count++;
        }
    }
    
    echo json_encode([
        'success' => true,
        'stocks' => $stocks,
        'stats' => [
            'total_items' => $total_items,
            'total_orders' => $total_orders,
            'low_stock_count' => $low_stock_count,
            'new_stock_count' => $new_stock_count
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
