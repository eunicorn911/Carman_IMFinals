<?php
require_once '../config/database.php';

$error = '';
$success = false;

// Handle form submission with prepared statements (SQL Injection Protection)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Input validation
    $room_number = trim($_POST['room_number'] ?? '');
    $room_type = trim($_POST['room_type'] ?? '');
    $price_per_night = trim($_POST['price_per_night'] ?? '');
    $capacity = trim($_POST['capacity'] ?? '');
    $status = trim($_POST['status'] ?? 'Available');
    $description = trim($_POST['description'] ?? '');

    // Validate inputs
    if (empty($room_number) || empty($room_type) || empty($price_per_night) || empty($capacity)) {
        $error = 'All fields are required!';
    } elseif (!is_numeric($price_per_night) || $price_per_night < 0) {
        $error = 'Price must be a positive number!';
    } elseif (!is_numeric($capacity) || $capacity < 1) {
        $error = 'Capacity must be a positive number!';
    } else {
        try {
            // Use prepared statement to prevent SQL injection
            $stmt = $conn->prepare("
                INSERT INTO rooms (room_number, room_type, price_per_night, capacity, status, description)
                VALUES (:room_number, :room_type, :price_per_night, :capacity, :status, :description)
            ");

            $stmt->execute([
                ':room_number' => $room_number,
                ':room_type' => $room_type,
                ':price_per_night' => $price_per_night,
                ':capacity' => $capacity,
                ':status' => $status,
                ':description' => $description
            ]);

            $success = true;
            header('Location: read.php?success=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Room number already exists!';
            } else {
                $error = 'Error creating room: ' . $e->getMessage();
            }
        }
    }
}

include '../includes/header.php';
?>

<h2>➕ Add New Room</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label for="room_number">Room Number *</label>
        <input type="text" id="room_number" name="room_number" required value="<?php echo htmlspecialchars($_POST['room_number'] ?? ''); ?>">
    </div>

    <div class="form-group">
        <label for="room_type">Room Type *</label>
        <select id="room_type" name="room_type" required>
            <option value="">-- Select Type --</option>
            <option value="Single" <?php echo (($_POST['room_type'] ?? '') === 'Single') ? 'selected' : ''; ?>>Single</option>
            <option value="Double" <?php echo (($_POST['room_type'] ?? '') === 'Double') ? 'selected' : ''; ?>>Double</option>
            <option value="Suite" <?php echo (($_POST['room_type'] ?? '') === 'Suite') ? 'selected' : ''; ?>>Suite</option>
        </select>
    </div>

    <div class="form-group">
        <label for="price_per_night">Price per Night ($) *</label>
        <input type="number" id="price_per_night" name="price_per_night" step="0.01" min="0" required value="<?php echo htmlspecialchars($_POST['price_per_night'] ?? ''); ?>">
    </div>

    <div class="form-group">
        <label for="capacity">Capacity (Persons) *</label>
        <input type="number" id="capacity" name="capacity" min="1" required value="<?php echo htmlspecialchars($_POST['capacity'] ?? ''); ?>">
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="Available" selected>Available</option>
            <option value="Occupied">Occupied</option>
            <option value="Maintenance">Maintenance</option>
        </select>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Add a description for this room..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
    </div>

    <div class="btn-group">
        <button type="submit" class="btn btn-success">✓ Add Room</button>
        <a href="read.php" class="btn">Cancel</a>
    </div>
</form>

<?php include '../includes/footer.php'; ?>