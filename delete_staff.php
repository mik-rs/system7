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
    echo json_encode(['success' => false, 'message' => 'Staff ID is required']);
    exit;
}

$id = $data['id'];

// Prevent admin from deleting themselves
if ($id == $_SESSION['id']) {
    echo json_encode(['success' => false, 'message' => 'You cannot delete your own account']);
    exit;
}

try {
    // Check if staff exists
    $stmt = $conn->prepare("SELECT id, role, email FROM staff_accounts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Staff member not found');
    }
    
    $staff = $result->fetch_assoc();
    
    // Prevent admin from deleting themselves (check by email with session)
    if (isset($_SESSION['email']) && $staff['email'] === $_SESSION['email']) {
        throw new Exception('You cannot delete your own account');
    }
    
    // Prevent deleting the only admin
    if ($staff['role'] === 'admin') {
        $stmt = $conn->prepare("SELECT COUNT(*) as admin_count FROM staff_accounts WHERE role = 'admin'");
        $stmt->execute();
        $result = $stmt->get_result();
        $admin_count = $result->fetch_assoc()['admin_count'];
        
        if ($admin_count <= 1) {
            throw new Exception('Cannot delete the only admin account');
        }
    }
    
    // Delete from staff_accounts
    $stmt = $conn->prepare("DELETE FROM staff_accounts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    if ($stmt->affected_rows === 0) {
        throw new Exception('Failed to delete staff member');
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Staff removed successfully'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
