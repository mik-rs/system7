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

try {
    // Get all customers (role = 'customer' from userinfo table)
    $stmt = $conn->prepare("
        SELECT 
            u.id,
            u.email,
            u.contact,
            u.role,
            p.first_name,
            p.last_name,
            p.address,
            COALESCE(p.created_at, NOW()) as created_at,
            (SELECT COUNT(*) FROM orders WHERE user_id = u.id AND status NOT IN ('cancelled', 'rejected')) as order_count
        FROM userinfo u
        LEFT JOIN user_profiles p ON u.id = p.user_id
        WHERE u.role = 'customer'
        ORDER BY COALESCE(p.created_at, NOW()) DESC
    ");
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $customers = [];
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
    
    // Calculate statistics
    $total = count($customers);
    $active = 0; // Only customers with delivered orders
    $with_orders = 0;
    $new_this_month = 0;
    
    $current_month = date('Y-m');
    
    foreach ($customers as $customer) {
        if ($customer['order_count'] > 0) {
            $with_orders++;
            // Check if customer has at least one delivered order
            $check_stmt = $conn->prepare("SELECT COUNT(*) as delivered_count FROM orders WHERE user_id = ? AND status = 'delivered'");
            $check_stmt->bind_param("i", $customer['id']);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            if ($check_result->fetch_assoc()['delivered_count'] > 0) {
                $active++;
            }
        }
        
        $created_month = date('Y-m', strtotime($customer['created_at']));
        if ($created_month === $current_month) {
            $new_this_month++;
        }
    }
    
    echo json_encode([
        'success' => true,
        'customers' => $customers,
        'stats' => [
            'total' => $total,
            'active' => $active,
            'with_orders' => $with_orders,
            'new_this_month' => $new_this_month
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
