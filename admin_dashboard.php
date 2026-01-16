<?php
// Description: Admin Dashboard for ticket management.
require_once 'config/db.php';
session_start();

// Check if logged in user is Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// If Admin changes ticket status
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $booking_id = $_POST['booking_id'];
    $new_status = $_POST['action']; // 'confirmed' or 'cancelled'

    try {
        $stmt = $conn->prepare("UPDATE bookings SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $new_status, ':id' => $booking_id]);
        $message = "Ticket status updated.";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Fetch all bookings and associated user data
$bookings = [];
try {
    $sql = "SELECT b.id, u.username, f.origin, f.destination, b.booking_date, b.status 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            JOIN flights f ON b.flight_id = f.id 
            ORDER BY b.booking_date DESC";
    $stmt = $conn->query($sql);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Fetch messages
$messages = [];
try {
    $stmt = $conn->query("SELECT * FROM messages ORDER BY sent_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Ignore error if table doesn't exist yet
}

// Admin Stats
$totalRevenue = 0;
$totalUsers = 0;
$totalBookings = 0;
$totalFlights = 0;

try {
    // Revenue (Sum of price for confirmed bookings)
    $revenueSql = "SELECT SUM(f.price) as revenue FROM bookings b JOIN flights f ON b.flight_id = f.id WHERE b.status = 'confirmed'";
    $filter = $_GET['filter'] ?? 'all';

    if ($filter == 'today') {
        $revenueSql .= " AND DATE(b.booking_date) = CURRENT_DATE";
    } elseif ($filter == 'yesterday') {
        $revenueSql .= " AND DATE(b.booking_date) = CURRENT_DATE - INTERVAL '1 day'";
    }

    $stmt = $conn->query($revenueSql);
    $totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['revenue'] ?? 0;

    // Users
    $stmt = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
    $totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Bookings
    $bookingsSql = "SELECT COUNT(*) as count FROM bookings";
    // Reuse the same filter logic, but we need to check if table alias 'b' is valid or query needs adjusting.
    // In this simple query 'bookings', we can filter directly.

    if ($filter == 'today') {
        $bookingsSql .= " WHERE DATE(booking_date) = CURRENT_DATE";
    } elseif ($filter == 'yesterday') {
        $bookingsSql .= " WHERE DATE(booking_date) = CURRENT_DATE - INTERVAL '1 day'";
    }

    $stmt = $conn->query($bookingsSql);
    $totalBookings = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Flights
    $stmt = $conn->query("SELECT COUNT(*) as count FROM flights");
    $totalFlights = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
} catch (PDOException $e) {
    // Handle error
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Travel Agency</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo">Admin Panel</a>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="logout.php" class="nav-btn" style="background-color: #ff7e67;">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>Ticket Management (Admin)</h1>
            <a href="admin_add_flight.php" class="btn">Add New Flight</a>
        </div>

        <?php if ($message) { ?>
            <p style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo $message; ?>
            </p>
        <?php } ?>


        <!-- Admin High-Level Stats -->
        <div class="card-grid" style="grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
            <div class="stat-card"
                style="background: linear-gradient(135deg, #2c3e50, #4ca1af); color: white; position: relative;">
                <div class="stat-content">
                    <div style="display: flex; justify-content: space-between; align-items: start; width: 100%;">
                        <h3>Revenue</h3>
                        <form method="GET" style="margin-bottom: 5px;">
                            <select name="filter" onchange="this.form.submit()"
                                style="background: rgba(255,255,255,0.2); border: none; color: white; padding: 2px 5px; border-radius: 4px; font-size: 0.8rem; cursor: pointer;">
                                <option value="all" style="color: black;" <?php echo $filter == 'all' ? 'selected' : ''; ?>>All Time</option>
                                <option value="today" style="color: black;" <?php echo $filter == 'today' ? 'selected' : ''; ?>>Today</option>
                                <option value="yesterday" style="color: black;" <?php echo $filter == 'yesterday' ? 'selected' : ''; ?>>
                                    Yesterday</option>
                            </select>
                        </form>
                    </div>
                    <span
                        style="display: block; margin-top: 5px;">$<?php echo number_format($totalRevenue, 2); ?></span>
                </div>
                <i class="fas fa-dollar-sign stat-icon" style="opacity: 0.3;"></i>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #1d976c, #93f9b9); color: white;">
                <div class="stat-content">
                    <h3>Users</h3>
                    <span><?php echo $totalUsers; ?></span>
                </div>
                <i class="fas fa-users stat-icon" style="opacity: 0.3;"></i>
            </div>
            <div class="stat-card"
                style="background: linear-gradient(135deg, #ff512f, #dd2476); color: white; position: relative;">
                <div class="stat-content">
                    <div style="display: flex; justify-content: space-between; align-items: start; width: 100%;">
                        <h3>Total Bookings</h3>
                        <!-- We can't have two forms submitting 'filter' independently easily if we want one global filter. 
                             However, based on the request "click inside", likely they act as a global dashboard filter or per-card.
                             Since we use GET ?filter=..., changing one changes the URL, affecting ALL cards that listen to $filter.
                             This is good. We just duplicate the dropdown control. -->
                        <form method="GET" style="margin-bottom: 5px;">
                            <select name="filter" onchange="this.form.submit()"
                                style="background: rgba(255,255,255,0.2); border: none; color: white; padding: 2px 5px; border-radius: 4px; font-size: 0.8rem; cursor: pointer;">
                                <option value="all" style="color: black;" <?php echo $filter == 'all' ? 'selected' : ''; ?>>All Time</option>
                                <option value="today" style="color: black;" <?php echo $filter == 'today' ? 'selected' : ''; ?>>Today</option>
                                <option value="yesterday" style="color: black;" <?php echo $filter == 'yesterday' ? 'selected' : ''; ?>>Yesterday</option>
                            </select>
                        </form>
                    </div>
                    <span style="display: block; margin-top: 5px;"><?php echo $totalBookings; ?></span>
                </div>
                <i class="fas fa-ticket-alt stat-icon" style="opacity: 0.3;"></i>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #42275a, #734b6d); color: white;">
                <div class="stat-content">
                    <h3>Flights</h3>
                    <span><?php echo $totalFlights; ?></span>
                </div>
                <i class="fas fa-plane stat-icon" style="opacity: 0.3;"></i>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="card" style="margin-bottom: 30px;">
            <h3><i class="fas fa-link"></i> Quick Management</h3>
            <div style="display: flex; gap: 15px; margin-top: 15px;">
                <a href="admin_users.php" class="btn" style="background: #3498db;"><i class="fas fa-users-cog"></i>
                    Manage Users</a>
                <a href="flights.php" class="btn" style="background: #e67e22;"><i class="fas fa-plane"></i> Manage
                    Flights</a>
            </div>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Flight</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $book) { ?>
                        <tr>
                            <td>#
                                <?php echo $book['id']; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($book['username']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($book['origin']) . " -> " . htmlspecialchars($book['destination']); ?>
                            </td>
                            <td>
                                <?php echo date('M j, Y', strtotime($book['booking_date'])); ?>
                            </td>
                            <td>
                                <?php
                                $statusColor = 'orange'; // Default (Pending)
                                if ($book['status'] == 'confirmed')
                                    $statusColor = 'green';
                                if ($book['status'] == 'cancelled')
                                    $statusColor = 'red';
                                ?>
                                <span style="font-weight: bold; color: <?php echo $statusColor; ?>;">
                                    <?php echo ucfirst($book['status']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" style="display: inline-flex; gap: 5px;">
                                    <input type="hidden" name="booking_id" value="<?php echo $book['id']; ?>">

                                    <?php if ($book['status'] == 'pending' || $book['status'] == 'pending_payment'): ?>
                                        <button type="submit" name="action" value="confirmed" class="btn"
                                            style="padding: 5px 10px; font-size: 0.8rem; background-color: #28a745;">Approve</button>
                                    <?php endif; ?>

                                    <?php if ($book['status'] != 'cancelled'): ?>
                                        <button type="submit" name="action" value="cancelled" class="btn"
                                            style="padding: 5px 10px; font-size: 0.8rem; background-color: #dc3545;">Reject</button>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="card" style="margin-top: 30px;">
            <h2 style="margin-bottom: 20px;">Messages (Contact Messages)</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
                        <th style="padding: 12px; text-align: left;">Name</th>
                        <th style="padding: 12px; text-align: left;">Email</th>
                        <th style="padding: 12px; text-align: left;">Message</th>
                        <th style="padding: 12px; text-align: left;">Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($messages) > 0) { ?>
                        <?php foreach ($messages as $msg) { ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px; font-weight: bold;"><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td style="padding: 12px; color: #555;"><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td style="padding: 12px;"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                                <td style="padding: 12px; color: #777; font-size: 0.9em;">
                                    <?php echo date('M j, H:i', strtotime($msg['sent_at'])); ?>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px; color: #777;">No messages found.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>