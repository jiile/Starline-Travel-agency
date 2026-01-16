<?php
require_once 'config/db.php';

try {
    // Check if column exists first
    $check = $conn->query("SELECT column_name FROM information_schema.columns WHERE table_name='users' AND column_name='reset_token'");
    if ($check->rowCount() == 0) {
        $conn->exec("ALTER TABLE users ADD COLUMN reset_token VARCHAR(10) DEFAULT NULL;");
        $conn->exec("ALTER TABLE users ADD COLUMN reset_expires TIMESTAMP DEFAULT NULL;");
        echo "Migration successful: reset columns added.\n";
    } else {
        echo "Columns already exist.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>