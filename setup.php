<?php
/**
 * Hotel Management System - Database Setup Script
 * This script initializes the database and creates all necessary tables
 */

$host = "localhost";
$user = "root";
$pass = "";
$db = "hotel_system";

try {
    // Connect without selecting a database
    $conn = new PDO("mysql:host=$host", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>Hotel Management System - Setup</h1>";
    
    // Create database
    echo "<h2>Step 1: Creating Database...</h2>";
    $conn->exec("CREATE DATABASE IF NOT EXISTS `$db`");
    echo "<p style='color: green;'>✓ Database created or already exists</p>";
    
    // Select the database
    $conn->exec("USE `$db`");
    
    // Drop existing tables to start fresh
    echo "<h2>Step 1.5: Cleaning up...</h2>";
    $conn->exec("DROP TABLE IF EXISTS bookings");
    $conn->exec("DROP TABLE IF EXISTS guests");
    $conn->exec("DROP TABLE IF EXISTS rooms");
    echo "<p style='color: green;'>✓ Old tables removed</p>";
    
    // Create Rooms Table
    echo "<h2>Step 2: Creating Tables...</h2>";
    
    $conn->exec("
        CREATE TABLE rooms (
            room_id INT PRIMARY KEY AUTO_INCREMENT,
            room_number VARCHAR(10) NOT NULL UNIQUE,
            room_type ENUM('Single', 'Double', 'Suite') NOT NULL,
            price_per_night DECIMAL(10, 2) NOT NULL,
            capacity INT NOT NULL,
            status ENUM('Available', 'Occupied', 'Maintenance') DEFAULT 'Available',
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");
    echo "<p style='color: green;'>✓ Rooms table created</p>";
    
    // Create Guests Table
    $conn->exec("
        CREATE TABLE guests (
            guest_id INT PRIMARY KEY AUTO_INCREMENT,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            national_id VARCHAR(50) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<p style='color: green;'>✓ Guests table created</p>";
    
    // Create Bookings Table
    $conn->exec("
        CREATE TABLE bookings (
            booking_id INT PRIMARY KEY AUTO_INCREMENT,
            guest_id INT NOT NULL,
            room_id INT NOT NULL,
            check_in_date DATE NOT NULL,
            check_out_date DATE NOT NULL,
            number_of_guests INT NOT NULL,
            total_price DECIMAL(10, 2) NOT NULL,
            payment_status ENUM('Pending', 'Completed', 'Cancelled') DEFAULT 'Pending',
            special_requests TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT fk_bookings_guest FOREIGN KEY (guest_id) REFERENCES guests(guest_id) ON DELETE CASCADE,
            CONSTRAINT fk_bookings_room FOREIGN KEY (room_id) REFERENCES rooms(room_id) ON DELETE CASCADE,
            INDEX idx_check_in (check_in_date),
            INDEX idx_check_out (check_out_date)
        )
    ");
    
    // Insert sample data
    echo "<h2>Step 3: Inserting Sample Data...</h2>";
    
    // Check if rooms already exist
    $stmt = $conn->prepare("SELECT COUNT(*) FROM rooms");
    $stmt->execute();
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        $conn->exec("
            INSERT INTO rooms (room_number, room_type, price_per_night, capacity, status, description) VALUES
            ('101', 'Single', 50.00, 1, 'Available', 'Comfortable single room with city view'),
            ('102', 'Double', 80.00, 2, 'Available', 'Spacious double room with queen bed'),
            ('103', 'Suite', 150.00, 4, 'Available', 'Luxury suite with living area'),
            ('104', 'Single', 50.00, 1, 'Available', 'Single room with modern amenities'),
            ('105', 'Double', 80.00, 2, 'Occupied', 'Double room overlooking the garden')
        ");
        echo "<p style='color: green;'>✓ Sample rooms added</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Rooms already exist, skipping sample data</p>";
    }
    
    echo "<h2 style='color: green;'>✓ Database setup completed successfully!</h2>";
    echo "<p><a href='index.php' style='padding: 10px 20px; background: #00bcd4; color: white; text-decoration: none; border-radius: 5px;'>Go to Home Page</a></p>";
    
} catch(PDOException $e) {
    echo "<h2 style='color: red;'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</h2>";
    echo "<p><a href='javascript:history.back()'>Go Back</a></p>";
}
?>
