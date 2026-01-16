<?php
require_once 'config/db.php';
session_start();

// Check if logged in user is Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: flights.php");
    exit();
}

$message = "";

// If update form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $price = $_POST['price'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];

    try {
        $sql = "UPDATE flights SET origin = :origin, destination = :destination, price = :price, departure_time = :departure_time, arrival_time = :arrival_time WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':origin' => $origin,
            ':destination' => $destination,
            ':price' => $price,
            ':departure_time' => $departure_time,
            ':arrival_time' => $arrival_time,
            ':id' => $id
        ]);
        $message = "Flight updated successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Fetch flight data
try {
    $stmt = $conn->prepare("SELECT * FROM flights WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $flight = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$flight) {
        echo "Flight not found.";
        exit();
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Flight - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo"><i class="fas fa-shield-alt"></i> Admin Panel</a>
        <ul>
            <li><a href="flights.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Flights</a>
            </li>
            <li><a href="logout.php" class="nav-btn" style="background-color: var(--grad-red);"><i
                        class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="admin-form-container">
            <div style="text-align: center; margin-bottom: 30px;">
                <h1 style="font-size: 2rem; margin-bottom: 10px;">Edit Flight Details</h1>
                <p style="color: #777;">Update the route information below</p>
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

            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Origin</label>
                        <div class="input-icon-wrapper">
                            <input type="text" name="origin" required placeholder="From City"
                                value="<?php echo htmlspecialchars($flight['origin']); ?>">
                            <i class="fas fa-plane-departure"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Destination</label>
                        <div class="input-icon-wrapper">
                            <input type="text" name="destination" required placeholder="To City"
                                value="<?php echo htmlspecialchars($flight['destination']); ?>">
                            <i class="fas fa-plane-arrival"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ticket Price ($)</label>
                    <div class="input-icon-wrapper">
                        <input type="number" step="0.01" min="0.01" name="price" required placeholder="0.00"
                            value="<?php echo htmlspecialchars($flight['price']); ?>">
                        <i class="fas fa-tag"></i>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Departure Time</label>
                        <div class="input-icon-wrapper">
                            <input type="datetime-local" name="departure_time" required
                                value="<?php echo date('Y-m-d\TH:i', strtotime($flight['departure_time'])); ?>">
                            <i class="far fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Arrival Time</label>
                        <div class="input-icon-wrapper">
                            <input type="datetime-local" name="arrival_time" required
                                value="<?php echo date('Y-m-d\TH:i', strtotime($flight['arrival_time'])); ?>">
                            <i class="far fa-calendar-check"></i>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn"
                        style="justify-content: center; font-size: 1.1rem; padding: 16px;">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="flights.php" class="btn btn-secondary"
                        style="justify-content: center; background: #eef2f7; color: #555; padding: 16px;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>