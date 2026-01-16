<?php
require_once 'config/db.php';
session_start();

// Check if logged in user is Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];

    if ($user_id == $_SESSION['user_id']) {
        header("Location: admin_users.php?message=You cannot delete yourself!");
        exit();
    }

    try {
        // Delete user (This will delete their bookings as well if FK cascade is set, otherwise it might cause an error.
        // For simplicity now assume standard delete. Ideally we delete booking first manually or rely on DB constraint)

        // Note: In production, simply deactivating is better. Here we DELETE.
        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([':id' => $user_id]);

        header("Location: admin_users.php?message=User has been deleted.");
        exit();
    } catch (PDOException $e) {
        // If error (e.g., FK constraint), show it.
        // We might need to delete bookings first if CASCADE isn't set.
        // Let's safe delete: Delete bookings first.
        try {
            $conn->prepare("DELETE FROM bookings WHERE user_id = :id")->execute([':id' => $user_id]);
            $conn->prepare("DELETE FROM users WHERE id = :id")->execute([':id' => $user_id]);
            header("Location: admin_users.php?message=User and their data have been deleted.");
            exit();
        } catch (PDOException $ex) {
            header("Location: admin_users.php?message=Error: " . $ex->getMessage());
            exit();
        }
    }
} else {
    header("Location: admin_users.php");
    exit();
}
?>