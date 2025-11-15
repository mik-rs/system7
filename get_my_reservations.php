<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['id'];

try {
    // Get user's reservations
    $stmt = $conn->prepare("
        SELECT 
            r.id,
            r.product_name,
            r.unit_size,
            r.quantity,
            r.status,
            r.reserved_at,
            r.fulfilled_at,
            s.current_stock
        FROM reservations r
        LEFT JOIN stocks s ON r.stock_id = s.id
        WHERE r.user_id = ?
        ORDER BY 
            CASE r.status 
                WHEN 'pending' THEN 1
                WHEN 'fulfilled' THEN 2
                WHEN 'cancelled' THEN 3
            END,
            r.reserved_at DESC
    ");
    
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reservations = [];
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'reservations' => $reservations
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
