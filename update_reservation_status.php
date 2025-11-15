<?php
session_start();
require_once 'db_connection.php';

// Check if user is staff or admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['reservation_id']) || !isset($data['status'])) {
    echo json_encode(['success' => false, 'message' => 'Reservation ID and status are required']);
    exit;
}

$reservation_id = intval($data['reservation_id']);
$status = $data['status'];
$notes = isset($data['notes']) ? $data['notes'] : null;

// Validate status
if (!in_array($status, ['pending', 'fulfilled', 'cancelled'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

try {
    // Get reservation details
    $stmt = $conn->prepare("SELECT * FROM reservations WHERE id = ?");
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Reservation not found']);
        exit;
    }
    
    $reservation = $result->fetch_assoc();
    
    // Update reservation status
    if ($status === 'fulfilled') {
        $stmt = $conn->prepare("
            UPDATE reservations 
            SET status = 'fulfilled', fulfilled_at = NOW(), notes = ?
            WHERE id = ?
        ");
        $stmt->bind_param("si", $notes, $reservation_id);
    } else {
        $stmt = $conn->prepare("
            UPDATE reservations 
            SET status = ?, notes = ?
            WHERE id = ?
        ");
        $stmt->bind_param("ssi", $status, $notes, $reservation_id);
    }
    
    $stmt->execute();
    
    $message = '';
    if ($status === 'fulfilled') {
        $message = 'Reservation marked as fulfilled';
    } elseif ($status === 'cancelled') {
        $message = 'Reservation cancelled';
    } else {
        $message = 'Reservation status updated';
    }
    
    echo json_encode([
        'success' => true,
        'message' => $message
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
