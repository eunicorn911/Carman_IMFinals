<?php
require_once '../config/database.php';

// Fetch all rooms using prepared statement (SQL Injection Protection)
$stmt = $conn->prepare("SELECT * FROM rooms ORDER BY room_number");
$stmt->execute();
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<h2>🏨 Manage Rooms</h2>
<div style="margin-bottom: 20px;">
    <a href="create.php" class="btn">➕ Add New Room</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✓ Room action completed successfully!</div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">✗ Error: <?php echo htmlspecialchars($_GET['error']); ?></div>
<?php endif; ?>

<?php if (empty($rooms)): ?>
    <div class="alert alert-info">No rooms found. <a href="create.php">Create one now</a></div>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Room Number</th>
            <th>Type</th>
            <th>Price per Night</th>
            <th>Capacity</th>
            <th>Status</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rooms as $room): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($room['room_number']); ?></strong></td>
                <td><?php echo htmlspecialchars($room['room_type']); ?></td>
                <td>$<?php echo number_format($room['price_per_night'], 2); ?></td>
                <td><?php echo htmlspecialchars($room['capacity']); ?> person(s)</td>
                <td>
                    <span class="status <?php echo strtolower(str_replace(' ', '', $room['status'])); ?>">
                        <?php echo htmlspecialchars($room['status']); ?>
                    </span>
                </td>
                <td><?php echo htmlspecialchars(substr($room['description'], 0, 30)); ?>...</td>
                <td>
                    <div class="action-btns">
                        <a href="update.php?id=<?php echo $room['room_id']; ?>" class="btn btn-warning">✏️ Edit</a>
                        <a href="delete.php?id=<?php echo $room['room_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this room?')">🗑️ Delete</a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>