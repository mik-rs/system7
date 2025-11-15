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

// Validate required fields
if (!isset($data['id']) || !isset($data['email']) || !isset($data['first_name']) || !isset($data['last_name'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$id = $data['id'];
$email = $data['email'];
$password = $data['password'] ?? '';
$first_name = $data['first_name'];
$last_name = $data['last_name'];
$contact = $data['contact'] ?? '';
$role = $data['role'] ?? 'staff';
$status = $data['status'] ?? 'active';

try {
    // Check if email exists for another user
    $stmt = $conn->prepare("SELECT id FROM staff_accounts WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        throw new Exception('Email already exists');
    }
    
    // Update staff_accounts table (password stored as plain text)
    if (!empty($password)) {
        // Update with new password (plain text)
        $stmt = $conn->prepare("
            UPDATE staff_accounts 
            SET email = ?, password = ?, first_name = ?, last_name = ?, role = ?, contact = ?, status = ? 
            WHERE id = ?
        ");
        $stmt->bind_param("sssssssi", $email, $password, $first_name, $last_name, $role, $contact, $status, $id);
    } else {
        // Update without changing password
        $stmt = $conn->prepare("
            UPDATE staff_accounts 
            SET email = ?, first_name = ?, last_name = ?, role = ?, contact = ?, status = ? 
            WHERE id = ?
        ");
        $stmt->bind_param("ssssssi", $email, $first_name, $last_name, $role, $contact, $status, $id);
    }
    $stmt->execute();
    
    if ($stmt->affected_rows === 0) {
        throw new Exception('Staff member not found or no changes made');
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Staff updated successfully'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
