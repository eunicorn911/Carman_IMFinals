<?php require_once 'config/database.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="hero">
    <h1>🏨 Hotel Management System</h1>
    <p>Manage rooms, bookings, and guests efficiently</p>
</div>

<?php
// Fetch dashboard statistics using prepared statements
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM rooms");
$stmt->execute();
$total_rooms = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM rooms WHERE status = 'Available'");
$stmt->execute();
$available_rooms = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM bookings");
$stmt->execute();
$total_bookings = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE payment_status = 'Pending'");
$stmt->execute();
$pending_bookings = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT SUM(total_price) as revenue FROM bookings WHERE payment_status = 'Completed'");
$stmt->execute();
$total_revenue = $stmt->fetchColumn() ?? 0;
?>

<div class="dashboard-cards">
    <div class="card">
        <div class="card-icon">🛏️</div>
        <h3>Total Rooms</h3>
        <p style="font-size: 2rem; color: var(--accent-color); font-weight: bold;"><?php echo $total_rooms; ?></p>
        <a href="rooms/read.php">View Rooms</a>
    </div>

    <div class="card">
        <div class="card-icon">✅</div>
        <h3>Available Rooms</h3>
        <p style="font-size: 2rem; color: var(--success-color); font-weight: bold;"><?php echo $available_rooms; ?></p>
        <a href="rooms/read.php">Manage Rooms</a>
    </div>

    <div class="card">
        <div class="card-icon">📅</div>
        <h3>Total Bookings</h3>
        <p style="font-size: 2rem; color: var(--primary-color); font-weight: bold;"><?php echo $total_bookings; ?></p>
        <a href="bookings/read.php">View Bookings</a>
    </div>

    <div class="card">
        <div class="card-icon">⏳</div>
        <h3>Pending Payments</h3>
        <p style="font-size: 2rem; color: var(--warning-color); font-weight: bold;"><?php echo $pending_bookings; ?></p>
        <a href="bookings/read.php">Check Payments</a>
    </div>

    <div class="card">
        <div class="card-icon">💰</div>
        <h3>Total Revenue</h3>
        <p style="font-size: 2rem; color: var(--success-color); font-weight: bold;">$<?php echo number_format($total_revenue, 2); ?></p>
        <a href="bookings/read.php">View Bookings</a>
    </div>

    <div class="card">
        <div class="card-icon">➕</div>
        <h3>New Booking</h3>
        <p>Create a new reservation</p>
        <a href="bookings/create.php">Book Now</a>
    </div>
</div>

<h2 style="margin-top: 3rem;">Recent Bookings</h2>

<?php
$stmt = $conn->prepare("
    SELECT 
        b.booking_id,
        b.check_in_date,
        g.first_name,
        g.last_name,
        r.room_number,
        b.total_price,
        b.payment_status
    FROM bookings b
    JOIN guests g ON b.guest_id = g.guest_id
    JOIN rooms r ON b.room_id = r.room_id
    ORDER BY b.created_at DESC
    LIMIT 5
");
$stmt->execute();
$recent_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if (empty($recent_bookings)): ?>
    <p style="text-align: center; color: #666; padding: 2rem;">No bookings yet. <a href="bookings/create.php">Create one</a></p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Guest Name</th>
            <th>Room</th>
            <th>Check-in Date</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($recent_bookings as $booking): ?>
            <tr>
                <td><?php echo htmlspecialchars($booking['first_name'] . ' ' . $booking['last_name']); ?></td>
                <td><?php echo htmlspecialchars($booking['room_number']); ?></td>
                <td><?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></td>
                <td>$<?php echo number_format($booking['total_price'], 2); ?></td>
                <td>
                    <span class="status <?php echo strtolower(str_replace(' ', '', $booking['payment_status'])); ?>">
                        <?php echo htmlspecialchars($booking['payment_status']); ?>
                    </span>
                </td>
                <td>
                    <a href="bookings/update.php?id=<?php echo $booking['booking_id']; ?>" class="btn btn-warning" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Edit</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
