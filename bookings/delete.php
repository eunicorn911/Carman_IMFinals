<?php
require_once '../config/database.php';

// Get booking ID from URL using prepared statement (SQL Injection Protection)
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($booking_id <= 0) {
    header('Location: read.php?error=Invalid booking');
    exit;
}

// Verify booking exists
$stmt = $conn->prepare("SELECT booking_id FROM bookings WHERE booking_id = :id");
$stmt->execute([':id' => $booking_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header('Location: read.php?error=Booking not found');
    exit;
}

try {
    // Use prepared statement to delete (SQL Injection Protection)
    $stmt = $conn->prepare("DELETE FROM bookings WHERE booking_id = :id");
    $stmt->execute([':id' => $booking_id]);

    header('Location: read.php?success=1');
    exit;
} catch (PDOException $e) {
    header('Location: read.php?error=' . urlencode('Error deleting booking: ' . $e->getMessage()));
    exit;
}
?>
