<?php
require_once 'config/db.php';

try {
    // Check if column exists first
    $check = $conn->query("SELECT column_name FROM information_schema.columns WHERE table_name='bookings' AND column_name='ticket_price'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE bookings ADD COLUMN ticket_price DECIMAL(10, 2) DEFAULT NULL;");
        echo "Migration successful: ticket_price column added.\n";

        // Populate existing bookings with base price if possible (optional, but good for data integrity)
        // For now we leave null or handle in app code
    } else {
        echo "Column ticket_price already exists.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>