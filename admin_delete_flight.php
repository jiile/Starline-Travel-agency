<?php
require_once 'config/db.php';
session_start();

// Check if logged in user is Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['flight_id'])) {
    $flight_id = $_POST['flight_id'];

    try {
        $stmt = $conn->prepare("DELETE FROM flights WHERE id = :id");
        $stmt->execute([':id' => $flight_id]);

        // Redirect back to flights page immediately
        header("Location: flights.php");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: flights.php");
    exit();
}
?>