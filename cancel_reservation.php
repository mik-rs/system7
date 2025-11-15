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

if (!isset($data['reservation_id'])) {
    echo json_encode(['success' => false, 'message' => 'Reservation ID is required']);
    exit;
}

$reservation_id = intval($data['reservation_id']);
$user_id = $_SESSION['id'];

try {
    // Verify reservation belongs to user and is pending
    $stmt = $conn->prepare("
        SELECT id FROM reservations 
        WHERE id = ? AND user_id = ? AND status = 'pending'
    ");
    $stmt->bind_param("ii", $reservation_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Reservation not found or cannot be cancelled'
        ]);
        exit;
    }
    
    // Cancel reservation
    $stmt = $conn->prepare("
        UPDATE reservations 
        SET status = 'cancelled'
        WHERE id = ?
    ");
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => 'Reservation cancelled successfully'
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
