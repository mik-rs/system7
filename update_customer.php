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
$address = $data['address'] ?? '';

try {
    // Start transaction
    $conn->begin_transaction();
    
    // Check if email exists for another user
    $stmt = $conn->prepare("SELECT id FROM userinfo WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        throw new Exception('Email already exists');
    }
    
    // Update userinfo table
    if (!empty($password)) {
        // Update with new password (plain text)
        $stmt = $conn->prepare("UPDATE userinfo SET email = ?, contact = ?, password = ? WHERE id = ?");
        $stmt->bind_param("sssi", $email, $contact, $password, $id);
    } else {
        // Update without changing password
        $stmt = $conn->prepare("UPDATE userinfo SET email = ?, contact = ? WHERE id = ?");
        $stmt->bind_param("ssi", $email, $contact, $id);
    }
    $stmt->execute();
    
    // Check if user_profiles exists
    $stmt = $conn->prepare("SELECT user_id FROM user_profiles WHERE user_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update existing profile
        $stmt = $conn->prepare("UPDATE user_profiles SET first_name = ?, last_name = ?, address = ? WHERE user_id = ?");
        $stmt->bind_param("sssi", $first_name, $last_name, $address, $id);
    } else {
        // Create new profile
        $stmt = $conn->prepare("INSERT INTO user_profiles (user_id, first_name, last_name, address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $id, $first_name, $last_name, $address);
    }
    $stmt->execute();
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Customer updated successfully'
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
