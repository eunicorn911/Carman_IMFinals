<?php
require_once '../config/database.php';

// Get room ID from URL using prepared statement (SQL Injection Protection)
$room_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($room_id <= 0) {
    header('Location: read.php?error=Invalid room');
    exit;
}

// Verify room exists
$stmt = $conn->prepare("SELECT room_id FROM rooms WHERE room_id = :id");
$stmt->execute([':id' => $room_id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$room) {
    header('Location: read.php?error=Room not found');
    exit;
}

try {
    // Use prepared statement to delete (SQL Injection Protection)
    $stmt = $conn->prepare("DELETE FROM rooms WHERE room_id = :id");
    $stmt->execute([':id' => $room_id]);

    header('Location: read.php?success=1');
    exit;
} catch (PDOException $e) {
    header('Location: read.php?error=' . urlencode('Error deleting room: ' . $e->getMessage()));
    exit;
}
?>
