<?php
require_once 'config/db.php';

try {
    // Check if column exists first to avoid error
    $check = $conn->query("SELECT column_name FROM information_schema.columns WHERE table_name='bookings' AND column_name='seat_number'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE bookings ADD COLUMN seat_number VARCHAR(10) DEFAULT NULL;");
        echo "Migration successful: seat_number column added.\n";
    } else {
        echo "Column seat_number already exists.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>