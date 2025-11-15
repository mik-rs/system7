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
$role = $data['role'] ?? 'staff';
$status = $data['status'] ?? 'active';
$join_date = $data['join_date'] ?? date('Y-m-d');

try {
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM staff_accounts WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        throw new Exception('Email already exists');
    }
    
    // Insert into staff_accounts table (password stored as plain text)
    $stmt = $conn->prepare("
        INSERT INTO staff_accounts (email, password, first_name, last_name, role, contact, status, join_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssssssss", $email, $password, $first_name, $last_name, $role, $contact, $status, $join_date);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Staff added successfully'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
