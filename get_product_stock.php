<?php
// No session required - public endpoint for viewing stock
header('Content-Type: application/json');
require_once 'db_connection.php';

try {
    // Check if connection is valid
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    // First check if tables exist
    $table_check = $conn->query("SHOW TABLES LIKE 'product_stock_mapping'");
    if ($table_check->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Tables not created. Please run SQL setup files.',
            'products' => []
        ]);
        exit;
    }
    
    // Get product stock information with mapping
    $stmt = $conn->prepare("
        SELECT 
            psm.product_name,
            s.id as stock_id,
            s.unit_size,
            s.current_stock,
            s.low_stock_threshold
        FROM product_stock_mapping psm
        LEFT JOIN stocks s ON psm.stock_id = s.id
        ORDER BY psm.product_name ASC
    ");
    
    if (!$stmt) {
        throw new Exception('Query preparation failed: ' . $conn->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'product_name' => $row['product_name'],
            'stock_id' => $row['stock_id'],
            'unit_size' => $row['unit_size'],
            'current_stock' => intval($row['current_stock']),
            'in_stock' => intval($row['current_stock']) > 0,
            'is_low_stock' => intval($row['current_stock']) <= intval($row['low_stock_threshold'])
        ];
    }
    
    echo json_encode([
        'success' => true,
        'products' => $products,
        'count' => count($products)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage(),
        'products' => []
    ]);
}
?>
