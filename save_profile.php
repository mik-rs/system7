<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($data['firstName']) || !isset($data['lastName']) || !isset($data['phone']) || !isset($data['address'])) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

$user_id = $_SESSION['id'];
$first_name = trim($data['firstName']);
$last_name = trim($data['lastName']);
$phone = trim($data['phone']);
$address = trim($data['address']);

// Validate fields are not empty
if (empty($first_name) || empty($last_name) || empty($phone) || empty($address)) {
    echo json_encode(['success' => false, 'message' => 'All fields must be filled']);
    exit;
}

try {
    // Check if profile exists
    $stmt = $conn->prepare("SELECT id FROM user_profiles WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update existing profile
        $stmt = $conn->prepare("UPDATE user_profiles SET first_name = ?, last_name = ?, address = ?, updated_at = NOW() WHERE user_id = ?");
        $stmt->bind_param("sssi", $first_name, $last_name, $address, $user_id);
    } else {
        // Insert new profile
        $stmt = $conn->prepare("INSERT INTO user_profiles (user_id, first_name, last_name, address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $first_name, $last_name, $address);
    }
    
    if ($stmt->execute()) {
        // Also update phone in userinfo table
        $stmt = $conn->prepare("UPDATE userinfo SET contact = ? WHERE id = ?");
        $stmt->bind_param("si", $phone, $user_id);
        $stmt->execute();
        
        echo json_encode([
            'success' => true,
            'message' => 'Profile updated successfully'
        ]);
    } else {
        throw new Exception('Failed to save profile');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
