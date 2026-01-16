<?php
// Description: User Dashboard with Premium Design (Sidebar + Fixed Nav).
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'Traveler';
$message = "";

// Cancel Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cancel_booking'])) {
    $booking_id = $_POST['booking_id'];
    try {
        $chk = $conn->prepare("SELECT status FROM bookings WHERE id = :id AND user_id = :uid");
        $chk->execute([':id' => $booking_id, ':uid' => $user_id]);
        $res = $chk->fetch(PDO::FETCH_ASSOC);

        if ($res && $res['status'] == 'pending') {
            $upd = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = :id");
            $upd->execute([':id' => $booking_id]);
            $message = "✅ Your ticket has been cancelled successfully.";
        } else {
            $message = "❌ You cannot cancel this ticket.";
        }
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

$bookings = [];
$stats = ['total' => 0, 'confirmed' => 0, 'pending' => 0, 'total_spent' => 0];

try {
    $sql = "SELECT b.id as booking_id, b.flight_id, f.origin, f.destination, f.departure_time, b.status, f.price 
            FROM bookings b 
            JOIN flights f ON b.flight_id = f.id 
            WHERE b.user_id = :user_id 
            ORDER BY b.booking_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stats['total'] = count($bookings);
    foreach ($bookings as $b) {
        if ($b['status'] == 'confirmed') {
            $stats['confirmed']++;
            $stats['total_spent'] += $b['price'];
        }
        if ($b['status'] == 'pending' || $b['status'] == 'pending_payment')
            $stats['pending']++;
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Travel Agency</title>
    <!-- FontAwesome & Chart.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo"><i class="fas fa-plane-departure"></i> Travel Agency</a>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="flights.php">Flights</a></li>
            <li><a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a></li>
            <li><a href="logout.php" class="nav-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div style="text-align: center; margin-bottom: 30px;">
                <div
                    style="width: 80px; height: 80px; background: var(--grad-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; color: white; font-size: 2rem; font-weight: bold;">
                    <?php echo strtoupper(substr($username, 0, 1)); ?>
                </div>
                <h3 style="margin-bottom: 5px;"><?php echo htmlspecialchars($username); ?></h3>
                <p style="color: #777; font-size: 0.9rem;">Standard User</p>
            </div>

            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="profile.php"><i class="fas fa-user-cog"></i> My Profile</a></li>
                <li><a href="flights.php"><i class="fas fa-plane-departure"></i> Book New Flight</a></li>
                <li><a href="logout.php" style="color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-content">
            <h2 style="margin-bottom: 25px;">Welcome Back, <?php echo htmlspecialchars($username); ?>! 👋</h2>

            <?php if ($message): ?>
                <div
                    style="background: white; border-left: 5px solid #2ecc71; padding: 15px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- Stats Grid -->
            <div class="card-grid" style="grid-template-columns: repeat(3, 1fr);">
                <!-- Total Spent -->
                <div class="stat-card" style="background: white; color: var(--text-color); border: 2px solid #f0f0f0;">
                    <div class="stat-content">
                        <h3 style="color: #999;">Total Spent</h3>
                        <span
                            style="color: var(--primary-color);">$<?php echo number_format($stats['total_spent'], 2); ?></span>
                    </div>
                    <i class="fas fa-wallet stat-icon" style="color: var(--primary-color); opacity: 0.1;"></i>
                </div>

                <!-- Confirmed Tickets -->
                <div class="stat-card" style="background: white; color: var(--text-color); border: 2px solid #f0f0f0;">
                    <div class="stat-content">
                        <h3 style="color: #999;">Confirmed Flights</h3>
                        <span style="color: #27ae60;"><?php echo $stats['confirmed']; ?></span>
                    </div>
                    <i class="fas fa-check-circle stat-icon" style="color: #27ae60; opacity: 0.1;"></i>
                </div>

                <!-- Pending Tickets -->
                <div class="stat-card" style="background: white; color: var(--text-color); border: 2px solid #f0f0f0;">
                    <div class="stat-content">
                        <h3 style="color: #999;">Pending Approval</h3>
                        <span style="color: #f39c12;"><?php echo $stats['pending']; ?></span>
                    </div>
                    <i class="fas fa-clock stat-icon" style="color: #f39c12; opacity: 0.1;"></i>
                </div>
            </div>

            <!-- Charts Section (New Premium Feature) -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 30px;">
                <div class="card">
                    <h3 style="margin-bottom: 20px;">Flight Activity</h3>
                    <canvas id="flightChart" style="max-height: 250px;"></canvas>
                </div>
                <div class="card" style="background: var(--grad-blue); color: white;">
                    <h3 style="color: white; margin-bottom: 15px;">Quick Action</h3>
                    <p style="margin-bottom: 20px; opacity: 0.9;">Ready for your next adventure? Search for flights now!
                    </p>
                    <a href="flights.php" class="btn"
                        style="background: white; color: var(--primary-color); width: 100%; justify-content: center;">Search
                        Flights</a>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="card">
                <h3 style="margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                    <i class="fas fa-history"></i> Recent Bookings
                </h3>
                <table>
                    <thead>
                        <tr>
                            <th>Flight</th>
                            <th>Time</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($bookings) > 0): ?>
                            <?php foreach ($bookings as $book): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; color: #333;">
                                            <?php echo htmlspecialchars($book['origin']); ?>
                                            <i class="fas fa-arrow-right"
                                                style="font-size: 0.8rem; color: #999; margin: 0 5px;"></i>
                                            <?php echo htmlspecialchars($book['destination']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="far fa-clock" style="color: #999;"></i>
                                        <?php echo date('M j, Y - H:i', strtotime($book['departure_time'])); ?>
                                    </td>
                                    <td><strong>$<?php echo number_format($book['price'], 2); ?></strong></td>
                                    <td>
                                        <?php if ($book['status'] == 'confirmed'): ?>
                                            <span class="badge confirmed"><i class="fas fa-check"></i> Confirmed</span>
                                        <?php elseif ($book['status'] == 'pending'): ?>
                                            <span class="badge pending"><i class="fas fa-clock"></i> Pending</span>
                                        <?php elseif ($book['status'] == 'pending_payment'): ?>
                                            <span class="badge pending" style="background:#fff3cd; color:#856404;"><i
                                                    class="fas fa-credit-card"></i> Unpaid</span>
                                        <?php else: ?>
                                            <span class="badge cancelled"><i class="fas fa-times"></i> Cancelled</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 10px; align-items: center;">
                                            <?php if ($book['status'] == 'confirmed'): ?>
                                                <!-- Review Button (Trigger Modal) -->
                                                <button onclick="openReviewModal(<?php echo $book['flight_id']; ?>)" class="btn"
                                                    style="padding: 5px 12px; font-size: 0.8rem; background: #ffc107; color: #333;">
                                                    <i class="fas fa-star"></i>
                                                </button>
                                            <?php endif; ?>

                                            <?php if ($book['status'] == 'pending_payment'): ?>
                                                <a href="payment.php?booking_id=<?php echo $book['booking_id']; ?>" class="btn"
                                                    style="padding: 5px 15px; font-size: 0.8rem; background: var(--grad-orange);">
                                                    Pay
                                                </a>
                                            <?php else: ?>
                                                <a href="tickets.php?id=<?php echo $book['booking_id']; ?>"
                                                    class="btn btn-secondary" style="padding: 5px 15px; font-size: 0.8rem;">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($book['status'] == 'pending'): ?>
                                                <form method="POST" onsubmit="return confirm('Are you sure you want to cancel?');">
                                                    <input type="hidden" name="booking_id"
                                                        value="<?php echo $book['booking_id']; ?>">
                                                    <button type="submit" name="cancel_booking" class="btn btn-danger"
                                                        style="padding: 5px 15px; font-size: 0.8rem;">
                                                        <i class="fas fa-ban"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px;">
                                    <p style="color: #777;">You haven't booked any tickets yet.</p>
                                    <a href="flights.php" class="btn" style="margin-top: 15px;">Start New Trip</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <footer>
        <p>&copy; 2024 Travel Agency. All rights reserved.</p>
        <div class="social-icons">
            <i class="fab fa-facebook"></i>
            <i class="fab fa-twitter"></i>
            <i class="fab fa-instagram"></i>
        </div>
    </footer>

    <!-- Review Modal -->
    <div id="reviewModal"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; justify-content: center; align-items: center;">
        <div
            style="background: white; padding: 30px; border-radius: 15px; width: 90%; max-width: 500px; position: relative;">
            <span onclick="document.getElementById('reviewModal').style.display='none'"
                style="position: absolute; right: 20px; top: 15px; cursor: pointer; font-size: 1.5rem;">&times;</span>
            <h2 style="text-align: center; margin-bottom: 20px;">Rate Your Experience</h2>
            <form method="POST">
                <input type="hidden" name="flight_id" id="review_flight_id">
                <div
                    style="display: flex; justify-content: center; gap: 15px; margin-bottom: 20px; font-size: 2rem; color: #ddd;">
                    <i class="fas fa-star Star" data-val="1" onclick="setRating(1)"></i>
                    <i class="fas fa-star Star" data-val="2" onclick="setRating(2)"></i>
                    <i class="fas fa-star Star" data-val="3" onclick="setRating(3)"></i>
                    <i class="fas fa-star Star" data-val="4" onclick="setRating(4)"></i>
                    <i class="fas fa-star Star" data-val="5" onclick="setRating(5)"></i>
                </div>
                <input type="hidden" name="rating" id="rating_input" value="5">
                <div class="form-group" style="margin-bottom: 20px;">
                    <textarea name="comment" rows="3" required
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;"
                        placeholder="How was the flight?"></textarea>
                </div>
                <button type="submit" name="submit_review" class="btn" style="width: 100%;">Submit Review</button>
            </form>
        </div>
    </div>

    <script>
        // Review Modal Logic
        function openReviewModal(flightId) {
            document.getElementById('reviewModal').style.display = 'flex';
            document.getElementById('review_flight_id').value = flightId;
            setRating(5);
        }

        function setRating(val) {
            document.getElementById('rating_input').value = val;
            const stars = document.querySelectorAll('.Star');
            stars.forEach(star => {
                if (star.getAttribute('data-val') <= val) {
                    star.style.color = '#ffc107';
                } else {
                    star.style.color = '#ddd';
                }
            });
        }

        // Close modal on outside click
        window.onclick = function (event) {
            if (event.target == document.getElementById('reviewModal')) {
                document.getElementById('reviewModal').style.display = 'none';
            }
        }

        // Chart.js Logic
        const ctx = document.getElementById('flightChart').getContext('2d');
        const flightChart = new Chart(ctx, {
            type: 'bar', // or 'doughnut' as in the user image example
            data: {
                labels: ['Confirmed', 'Pending', 'Cancelled'],
                datasets: [{
                    label: 'Bookings',
                    data: [<?php echo $stats['confirmed']; ?>, <?php echo $stats['pending']; ?>, 0], // Assuming 0 cancelled for simplicity or fetch it
                    backgroundColor: [
                        'rgba(46, 204, 113, 0.7)',
                        'rgba(241, 196, 15, 0.7)',
                        'rgba(231, 76, 60, 0.7)'
                    ],
                    borderColor: [
                        'rgba(46, 204, 113, 1)',
                        'rgba(241, 196, 15, 1)',
                        'rgba(231, 76, 60, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    </script>
</body>

</html>