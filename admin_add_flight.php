<?php
// Description: This page allows Admin to add new flights.
require_once 'config/db.php';
session_start();

// Check if logged in user is Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and trim inputs
    $origin = trim($_POST['origin']);
    $destination = trim($_POST['destination']);
    $price = trim($_POST['price']);
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];

    // Validation
    if (empty($origin) || empty($destination) || empty($price) || empty($departure_time) || empty($arrival_time)) {
        $message = "Please fill in all fields (spaces only are not allowed).";
    } elseif (!is_numeric($price) || $price <= 0) {
        $message = "Price must be a valid positive number.";
    } elseif (strtotime($arrival_time) <= strtotime($departure_time)) {
        $message = "Arrival time must be after the departure time.";
    } else {
        try {
            $sql = "INSERT INTO flights (origin, destination, price, departure_time, arrival_time) VALUES (:origin, :destination, :price, :departure_time, :arrival_time)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':origin' => $origin,
                ':destination' => $destination,
                ':price' => $price,
                ':departure_time' => $departure_time,
                ':arrival_time' => $arrival_time
            ]);
            $message = "New flight added successfully!";

            // Clear inputs after success
            $origin = $destination = $price = $departure_time = $arrival_time = "";

        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Flight - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo"><i class="fas fa-shield-alt"></i> Admin Panel</a>
        <ul>
            <li><a href="admin_dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Dashboard</a>
            </li>
            <li><a href="logout.php" class="nav-btn" style="background-color: var(--grad-red);"><i
                        class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="admin-form-container">
            <div style="text-align: center; margin-bottom: 30px;">
                <h1 style="font-size: 2rem; margin-bottom: 10px;">Add New Flight</h1>
                <p style="color: #777;">Create a new flight route for users to book</p>
            </div>

            <?php if ($message): ?>
                <div
                    style="background: <?php echo strpos($message, 'Error') !== false ? '#ffebee' : '#e3fcef'; ?>; 
                            color: <?php echo strpos($message, 'Error') !== false ? '#c0392b' : '#155724'; ?>; 
                            padding: 15px; border-radius: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                    <i
                        class="<?php echo strpos($message, 'Error') !== false ? 'fas fa-exclamation-circle' : 'fas fa-check-circle'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="admin_add_flight.php" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Origin</label>
                        <div class="input-icon-wrapper">
                            <input type="text" name="origin" required placeholder="From City"
                                value="<?php echo htmlspecialchars($origin ?? ''); ?>">
                            <i class="fas fa-plane-departure"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Destination</label>
                        <div class="input-icon-wrapper">
                            <input type="text" name="destination" required placeholder="To City"
                                value="<?php echo htmlspecialchars($destination ?? ''); ?>">
                            <i class="fas fa-plane-arrival"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ticket Price ($)</label>
                    <div class="input-icon-wrapper">
                        <input type="number" step="0.01" min="0.01" name="price" required placeholder="0.00"
                            value="<?php echo htmlspecialchars($price ?? ''); ?>">
                        <i class="fas fa-tag"></i>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Departure Time</label>
                        <div class="input-icon-wrapper">
                            <input type="datetime-local" name="departure_time" required
                                value="<?php echo htmlspecialchars($departure_time ?? ''); ?>"
                                placeholder="Select Date">
                            <i class="far fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Arrival Time</label>
                        <div class="input-icon-wrapper">
                            <input type="datetime-local" name="arrival_time" required
                                value="<?php echo htmlspecialchars($arrival_time ?? ''); ?>">
                            <i class="far fa-calendar-check"></i>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn"
                        style="justify-content: center; font-size: 1.1rem; padding: 16px;">
                        <i class="fas fa-plus-circle"></i> Add New Flight
                    </button>
                    <a href="admin_dashboard.php" class="btn btn-secondary"
                        style="justify-content: center; background: #eef2f7; color: #555; padding: 16px;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>