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
    // Get today's date
    $today = date('Y-m-d');
    
    // 1. Today's Sales - total sales amount for today (only delivered orders)
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(total_amount), 0) as today_sales 
        FROM orders 
        WHERE status = 'delivered' 
        AND delivered_at >= CURDATE() 
        AND delivered_at < CURDATE() + INTERVAL 1 DAY
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $today_sales = $result->fetch_assoc()['today_sales'];
    
    // 2. Pending Orders - count of pending orders
    $stmt = $conn->prepare("
        SELECT COUNT(*) as pending_count 
        FROM orders 
        WHERE status = 'pending'
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $pending_orders = $result->fetch_assoc()['pending_count'];
    
    // 3. Total Orders - total number of completed/delivered orders only
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total_count 
        FROM orders
        WHERE status = 'delivered'
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $total_orders = $result->fetch_assoc()['total_count'];
    
    // 4. Active Customers - unique customers who have completed/delivered orders
    $stmt = $conn->prepare("
        SELECT COUNT(DISTINCT user_id) as active_customers 
        FROM orders 
        WHERE user_id IS NOT NULL AND status = 'delivered'
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $active_customers = $result->fetch_assoc()['active_customers'];
    
    // Calculate percentages (comparing to yesterday for today's sales)
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(total_amount), 0) as yesterday_sales 
        FROM orders 
        WHERE status = 'delivered' 
        AND delivered_at >= CURDATE() - INTERVAL 1 DAY 
        AND delivered_at < CURDATE()
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $yesterday_sales = $result->fetch_assoc()['yesterday_sales'];
    
    $sales_change = 0;
    if ($yesterday_sales > 0) {
        $sales_change = (($today_sales - $yesterday_sales) / $yesterday_sales) * 100;
    } elseif ($today_sales > 0) {
        $sales_change = 100;
    }
    
    // Get pending orders change (compared to yesterday)
    $stmt = $conn->prepare("
        SELECT COUNT(*) as yesterday_pending 
        FROM orders 
        WHERE status = 'pending' AND DATE(created_at) = ?
    ");
    $stmt->bind_param("s", $yesterday);
    $stmt->execute();
    $result = $stmt->get_result();
    $yesterday_pending = $result->fetch_assoc()['yesterday_pending'];
    
    $stmt = $conn->prepare("
        SELECT COUNT(*) as today_pending 
        FROM orders 
        WHERE status = 'pending' AND DATE(created_at) = ?
    ");
    $stmt->bind_param("s", $today);
    $stmt->execute();
    $result = $stmt->get_result();
    $today_pending = $result->fetch_assoc()['today_pending'];
    
    $pending_change = 0;
    if ($yesterday_pending > 0) {
        $pending_change = (($today_pending - $yesterday_pending) / $yesterday_pending) * 100;
    } elseif ($today_pending > 0) {
        $pending_change = 100;
    }
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'today_sales' => floatval($today_sales),
            'sales_change' => round($sales_change, 2),
            'pending_orders' => intval($pending_orders),
            'pending_change' => round($pending_change, 2),
            'total_orders' => intval($total_orders),
            'active_customers' => intval($active_customers)
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
