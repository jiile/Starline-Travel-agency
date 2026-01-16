<?php
require_once 'config/db.php';

try {
    // Create reviews table
    $sql = "CREATE TABLE IF NOT EXISTS reviews (
        id SERIAL PRIMARY KEY,
        user_id INT REFERENCES users(id) ON DELETE CASCADE,
        flight_id INT REFERENCES flights(id) ON DELETE CASCADE,
        rating INT CHECK (rating >= 1 AND rating <= 5),
        comment TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );";

    $conn->exec($sql);
    echo "Migration successful: reviews table created.\n";

    // Insert dummy data for testing
    // Check if empty first
    $check = $conn->query("SELECT COUNT(*) FROM reviews");
    if ($check->fetchColumn() == 0) {
        // Need to find valid user and flight IDs first to avoid FK errors
        $u = $conn->query("SELECT id FROM users LIMIT 1")->fetchColumn();
        $f = $conn->query("SELECT id FROM flights LIMIT 1")->fetchColumn();

        if ($u && $f) {
            $stmt = $conn->prepare("INSERT INTO reviews (user_id, flight_id, rating, comment) VALUES 
                (:u, :f, 5, 'Amazing flight! Great service.'),
                (:u, :f, 4, 'Good experience, but slightly delayed.'),
                (:u, :f, 5, 'Best airline ever!')
            ");
            $stmt->execute([':u' => $u, ':f' => $f]);
            echo "Dummy reviews inserted.\n";
        }
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>