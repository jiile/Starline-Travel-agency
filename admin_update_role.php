<?php
require_once 'config/db.php';
session_start();

// Check if logged in user is Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id']) && isset($_POST['role'])) {
    $user_id = $_POST['user_id'];
    $new_role = $_POST['role'];

    // Prevent Admin from changing their own role to 'user' (lockout prevention)
    if ($user_id == $_SESSION['user_id']) {
        header("Location: admin_users.php?message=You cannot change your own role.");
        exit();
    }

    // Validate role
    if (!in_array($new_role, ['admin', 'user'])) {
        header("Location: admin_users.php?message=Invalid role selected.");
        exit();
    }

    try {
        $stmt = $conn->prepare("UPDATE users SET role = :role WHERE id = :id");
        $stmt->execute([':role' => $new_role, ':id' => $user_id]);
        header("Location: admin_users.php?message=User role updated successfully.");
    } catch (PDOException $e) {
        header("Location: admin_users.php?message=Error: " . $e->getMessage());
    }
} else {
    header("Location: admin_users.php");
}
exit();
?>