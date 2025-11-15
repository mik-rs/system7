<?php
session_start();
require_once 'db_connection.php';

// Check if user is staff or admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

try {
    // Get all reservations with customer and stock details
    $stmt = $conn->prepare("
        SELECT 
            r.id,
            r.user_id,
            r.stock_id,
            r.product_name,
            r.unit_size,
            r.quantity,
            r.status,
            r.reserved_at,
            r.fulfilled_at,
            r.notes,
            u.email as customer_email,
            u.first_name,
            u.last_name,
            s.current_stock,
            s.product_name as stock_product_name
        FROM reservations r
        LEFT JOIN userinfo u ON r.user_id = u.id
        LEFT JOIN stocks s ON r.stock_id = s.id
        ORDER BY 
            CASE r.status 
                WHEN 'pending' THEN 1
                WHEN 'fulfilled' THEN 2
                WHEN 'cancelled' THEN 3
            END,
            r.reserved_at DESC
    ");
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reservations = [];
    $stats = [
        'total' => 0,
        'pending' => 0,
        'fulfilled' => 0,
        'cancelled' => 0
    ];
    
    while ($row = $result->fetch_assoc()) {
        // Construct full customer name
        $customer_name = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
        if (empty($customer_name)) {
            $customer_name = $row['customer_email']; // Fallback to email
        }
        
        $row['customer_name'] = $customer_name;
        $row['customer_full_name'] = $customer_name;
        
        $reservations[] = $row;
        $stats['total']++;
        $stats[strtolower($row['status'])]++;
    }
    
    echo json_encode([
        'success' => true,
        'reservations' => $reservations,
        'stats' => $stats
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
