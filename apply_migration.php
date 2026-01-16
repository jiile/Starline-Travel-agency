<?php
require_once 'config/db.php';

try {
    echo "Applying migrations...\n";

    // Add payment_method column
    try {
        $conn->exec("ALTER TABLE bookings ADD COLUMN payment_method VARCHAR(50)");
        echo "Added 'payment_method' column.\n";
    } catch (PDOException $e) {
        echo "Column 'payment_method' might already exist or error: " . $e->getMessage() . "\n";
    }

    // Add transaction_id column
    try {
        $conn->exec("ALTER TABLE bookings ADD COLUMN transaction_id VARCHAR(100)");
        echo "Added 'transaction_id' column.\n";
    } catch (PDOException $e) {
        echo "Column 'transaction_id' might already exist or error: " . $e->getMessage() . "\n";
    }

    // Add paid_amount column
    try {
        $conn->exec("ALTER TABLE bookings ADD COLUMN paid_amount DECIMAL(10, 2)");
        echo "Added 'paid_amount' column.\n";
    } catch (PDOException $e) {
        echo "Column 'paid_amount' might already exist or error: " . $e->getMessage() . "\n";
    }

    // Change default status
    try {
        $conn->exec("ALTER TABLE bookings ALTER COLUMN status SET DEFAULT 'pending_payment'");
        echo "Updated default status to 'pending_payment'.\n";
    } catch (PDOException $e) {
        echo "Error setting default status: " . $e->getMessage() . "\n";
    }

    echo "Migration completed.\n";

} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>