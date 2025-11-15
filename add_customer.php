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
if (!isset($data['email']) || !isset($data['password']) || !isset($data['first_name']) || !isset($data['last_name'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$email = $data['email'];
$password = $data['password'];
$first_name = $data['first_name'];
$last_name = $data['last_name'];
$contact = $data['contact'] ?? '';
$address = $data['address'] ?? '';
$role = 'customer'; // Always customer

try {
    // Start transaction
    $conn->begin_transaction();
    
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM userinfo WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        throw new Exception('Email already exists');
    }
    
    // Insert into userinfo table (password as plain text, matching your system)
    $stmt = $conn->prepare("INSERT INTO userinfo (email, contact, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $email, $contact, $password, $role);
    $stmt->execute();
    
    $user_id = $conn->insert_id;
    
    // Insert into user_profiles table
    $stmt = $conn->prepare("INSERT INTO user_profiles (user_id, first_name, last_name, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $first_name, $last_name, $address);
    $stmt->execute();
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Customer added successfully'
    ]);
    
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
