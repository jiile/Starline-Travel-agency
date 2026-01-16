<?php
require_once 'config/db.php';

$email = 'mahadalle788@gmail.com'; // From the screenshot

echo "Checking for user: $email\n";

try {
    $stmt = $conn->prepare("SELECT id, email, reset_token, reset_expires, NOW() as db_now FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        print_r($user);
        echo "\nPHP Time: " . date("Y-m-d H:i:s") . "\n";
    } else {
        echo "User not found.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>