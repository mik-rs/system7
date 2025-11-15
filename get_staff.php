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
    // Get all staff from staff_accounts table
    $stmt = $conn->prepare("
        SELECT 
            id,
            email,
            first_name,
            last_name,
            role,
            contact,
            status,
            join_date,
            created_at
        FROM staff_accounts
        ORDER BY id DESC
    ");
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $staff = [];
    while ($row = $result->fetch_assoc()) {
        // Format join_date
        if ($row['join_date']) {
            $row['join_date'] = date('Y-m-d', strtotime($row['join_date']));
        } else {
            $row['join_date'] = date('Y-m-d');
        }
        
        $staff[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'staff' => $staff
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
