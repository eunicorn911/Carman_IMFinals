<?php
require_once '../config/database.php';

// Fetch all bookings with guest and room details using prepared statement
$stmt = $conn->prepare("
    SELECT 
        b.booking_id,
        b.check_in_date,
        b.check_out_date,
        b.number_of_guests,
        b.total_price,
        b.payment_status,
        b.created_at,
        g.first_name,
        g.last_name,
        g.email,
        g.phone,
        r.room_number,
        r.room_type,
        r.price_per_night
    FROM bookings b
    JOIN guests g ON b.guest_id = g.guest_id
    JOIN rooms r ON b.room_id = r.room_id
    ORDER BY b.check_in_date DESC
");
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<h2>📅 Manage Bookings</h2>
<div style="margin-bottom: 20px;">
    <a href="create.php" class="btn">➕ New Booking</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✓ Booking action completed successfully!</div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">✗ Error: <?php echo htmlspecialchars($_GET['error']); ?></div>
<?php endif; ?>

<?php if (empty($bookings)): ?>
    <div class="alert alert-info">No bookings found. <a href="create.php">Create one now</a></div>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Booking ID</th>
            <th>Guest Name</th>
            <th>Email</th>
            <th>Room</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Guests</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><strong>#<?php echo htmlspecialchars($booking['booking_id']); ?></strong></td>
                <td><?php echo htmlspecialchars($booking['first_name'] . ' ' . $booking['last_name']); ?></td>
                <td><?php echo htmlspecialchars($booking['email']); ?></td>
                <td>
                    <strong><?php echo htmlspecialchars($booking['room_number']); ?></strong>
                    <br><span style="font-size: 0.9rem; color: #666;"><?php echo htmlspecialchars($booking['room_type']); ?></span>
                </td>
                <td><?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></td>
                <td><?php echo date('M d, Y', strtotime($booking['check_out_date'])); ?></td>
                <td><?php echo htmlspecialchars($booking['number_of_guests']); ?></td>
                <td>$<?php echo number_format($booking['total_price'], 2); ?></td>
                <td>
                    <span class="status <?php echo strtolower(str_replace(' ', '', $booking['payment_status'])); ?>">
                        <?php echo htmlspecialchars($booking['payment_status']); ?>
                    </span>
                </td>
                <td>
                    <div class="action-btns">
                        <a href="update.php?id=<?php echo $booking['booking_id']; ?>" class="btn btn-warning">✏️ Edit</a>
                        <a href="delete.php?id=<?php echo $booking['booking_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this booking?')">🗑️ Delete</a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
