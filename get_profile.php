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
    // Get user info including phone from userinfo table
    $stmt = $conn->prepare("SELECT email, contact as phone FROM userinfo WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    // Get profile data from user_profiles table
    $stmt = $conn->prepare("SELECT first_name, last_name, address FROM user_profiles WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $profile = [];
    if ($result->num_rows > 0) {
        $profile = $result->fetch_assoc();
    } else {
        // Return empty profile if not exists
        $profile = [
            'first_name' => '',
            'last_name' => '',
            'address' => ''
        ];
    }
    
    // Merge user and profile data
    $data = array_merge($user, $profile);
    
    echo json_encode([
        'success' => true,
        'profile' => $data
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
