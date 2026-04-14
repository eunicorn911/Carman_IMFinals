<?php
require_once '../config/database.php';

$error = '';

// Fetch available rooms using prepared statement
$stmt = $conn->prepare("
    SELECT room_id, room_number, room_type, price_per_night 
    FROM rooms 
    WHERE status = 'Available'
    ORDER BY room_number
");
$stmt->execute();
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission with prepared statements (SQL Injection Protection)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Input validation
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $national_id = trim($_POST['national_id'] ?? '');
    $room_id = intval($_POST['room_id'] ?? 0);
    $check_in_date = trim($_POST['check_in_date'] ?? '');
    $check_out_date = trim($_POST['check_out_date'] ?? '');
    $number_of_guests = intval($_POST['number_of_guests'] ?? 0);
    $payment_status = trim($_POST['payment_status'] ?? 'Pending');
    $special_requests = trim($_POST['special_requests'] ?? '');

    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || 
        empty($national_id) || $room_id <= 0 || empty($check_in_date) || empty($check_out_date) || $number_of_guests <= 0) {
        $error = 'All required fields must be filled!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address!';
    } elseif (strtotime($check_in_date) >= strtotime($check_out_date)) {
        $error = 'Check-out date must be after check-in date!';
    } else {
        try {
            // Check if guest exists or create new one
            $stmt = $conn->prepare("SELECT guest_id FROM guests WHERE national_id = :national_id");
            $stmt->execute([':national_id' => $national_id]);
            $guest = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$guest) {
                // Create new guest using prepared statement
                $stmt = $conn->prepare("
                    INSERT INTO guests (first_name, last_name, email, phone, national_id)
                    VALUES (:first_name, :last_name, :email, :phone, :national_id)
                ");
                $stmt->execute([
                    ':first_name' => $first_name,
                    ':last_name' => $last_name,
                    ':email' => $email,
                    ':phone' => $phone,
                    ':national_id' => $national_id
                ]);
                $guest_id = $conn->lastInsertId();
            } else {
                $guest_id = $guest['guest_id'];
            }

            // Calculate total price
            $check_in = new DateTime($check_in_date);
            $check_out = new DateTime($check_out_date);
            $days = $check_out->diff($check_in)->days;

            // Get room price
            $stmt = $conn->prepare("SELECT price_per_night FROM rooms WHERE room_id = :room_id");
            $stmt->execute([':room_id' => $room_id]);
            $room_price = $stmt->fetchColumn();

            $total_price = $room_price * $days;

            // Create booking using prepared statement
            $stmt = $conn->prepare("
                INSERT INTO bookings (guest_id, room_id, check_in_date, check_out_date, number_of_guests, total_price, payment_status, special_requests)
                VALUES (:guest_id, :room_id, :check_in_date, :check_out_date, :number_of_guests, :total_price, :payment_status, :special_requests)
            ");
            $stmt->execute([
                ':guest_id' => $guest_id,
                ':room_id' => $room_id,
                ':check_in_date' => $check_in_date,
                ':check_out_date' => $check_out_date,
                ':number_of_guests' => $number_of_guests,
                ':total_price' => $total_price,
                ':payment_status' => $payment_status,
                ':special_requests' => $special_requests
            ]);

            header('Location: read.php?success=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Guest with this national ID already exists!';
            } else {
                $error = 'Error creating booking: ' . $e->getMessage();
            }
        }
    }
}

include '../includes/header.php';
?>

<h2>➕ Create New Booking</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST">
    <fieldset style="border: 1px solid #ddd; padding: 1rem; margin-bottom: 1.5rem; border-radius: 5px;">
        <legend style="padding: 0 0.5rem;"><strong>Guest Information</strong></legend>

        <div class="form-group">
            <label for="first_name">First Name *</label>
            <input type="text" id="first_name" name="first_name" required value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="last_name">Last Name *</label>
            <input type="text" id="last_name" name="last_name" required value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="tel" id="phone" name="phone" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="national_id">National ID *</label>
            <input type="text" id="national_id" name="national_id" required value="<?php echo htmlspecialchars($_POST['national_id'] ?? ''); ?>">
        </div>
    </fieldset>

    <fieldset style="border: 1px solid #ddd; padding: 1rem; margin-bottom: 1.5rem; border-radius: 5px;">
        <legend style="padding: 0 0.5rem;"><strong>Booking Information</strong></legend>

        <div class="form-group">
            <label for="room_id">Select Room *</label>
            <select id="room_id" name="room_id" required>
                <option value="">-- Select Available Room --</option>
                <?php foreach ($rooms as $room): ?>
                    <option value="<?php echo $room['room_id']; ?>" <?php echo (($_POST['room_id'] ?? '') == $room['room_id']) ? 'selected' : ''; ?>>
                        Room <?php echo htmlspecialchars($room['room_number']); ?> (<?php echo htmlspecialchars($room['room_type']); ?>) - $<?php echo number_format($room['price_per_night'], 2); ?>/night
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="check_in_date">Check-in Date *</label>
            <input type="date" id="check_in_date" name="check_in_date" required value="<?php echo htmlspecialchars($_POST['check_in_date'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="check_out_date">Check-out Date *</label>
            <input type="date" id="check_out_date" name="check_out_date" required value="<?php echo htmlspecialchars($_POST['check_out_date'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="number_of_guests">Number of Guests *</label>
            <input type="number" id="number_of_guests" name="number_of_guests" min="1" required value="<?php echo htmlspecialchars($_POST['number_of_guests'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="payment_status">Payment Status</label>
            <select id="payment_status" name="payment_status">
                <option value="Pending" selected>Pending</option>
                <option value="Completed" <?php echo (($_POST['payment_status'] ?? '') === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                <option value="Cancelled" <?php echo (($_POST['payment_status'] ?? '') === 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
            </select>
        </div>

        <div class="form-group">
            <label for="special_requests">Special Requests</label>
            <textarea id="special_requests" name="special_requests" placeholder="Any special requests..."><?php echo htmlspecialchars($_POST['special_requests'] ?? ''); ?></textarea>
        </div>
    </fieldset>

    <div class="btn-group">
        <button type="submit" class="btn btn-success">✓ Create Booking</button>
        <a href="read.php" class="btn">Cancel</a>
    </div>
</form>

<?php include '../includes/footer.php'; ?>
