<?php
// Description: This page displays all available flights (Premium Design).
require_once 'config/db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Flights - Travel Agency</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo"><i class="fas fa-plane-departure"></i> Travel Agency</a>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li><a href="admin_dashboard.php">Admin Panel</a></li>
                <?php else: ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                <?php endif; ?>
                <li><a href="logout.php" class="nav-btn" style="background-color: #ff7e67;"><i
                            class="fas fa-sign-out-alt"></i> Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="nav-btn"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container">
        <h1 style="display: flex; align-items: center; gap: 15px;">
            <i class="fas fa-list-alt" style="color: var(--primary-color);"></i> All Flights
        </h1>

        <!-- Search Form -->
        <div class="card" style="margin-bottom: 30px; padding: 20px;">
            <form method="GET"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: bold; margin-bottom: 5px; display: block;">Origin</label>
                    <input type="text" name="origin" placeholder="City..."
                        value="<?php echo htmlspecialchars($_GET['origin'] ?? ''); ?>"
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: bold; margin-bottom: 5px; display: block;">Destination</label>
                    <input type="text" name="destination" placeholder="City..."
                        value="<?php echo htmlspecialchars($_GET['destination'] ?? ''); ?>"
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: bold; margin-bottom: 5px; display: block;">Date</label>
                    <input type="date" name="date" value="<?php echo htmlspecialchars($_GET['date'] ?? ''); ?>"
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                    <button type="submit" class="btn" style="width: 100%; padding: 10px;"><i class="fas fa-search"></i>
                        Search</button>
                </div>
            </form>
            <?php if (isset($_GET['origin']) || isset($_GET['destination']) || isset($_GET['date'])): ?>
                <div style="margin-top: 15px; text-align: center;">
                    <a href="flights.php" style="color: #666; text-decoration: underline;">Clear Search</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-plane-departure"></i> Origin</th>
                        <th><i class="fas fa-plane-arrival"></i> Destination</th>
                        <th><i class="far fa-clock"></i> Departure Time</th>
                        <th><i class="far fa-clock"></i> Arrival Time</th>
                        <th><i class="fas fa-tag"></i> Price</th>
                        <th><i class="fas fa-cogs"></i> Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $sql = "SELECT * FROM flights WHERE 1=1";
                        $params = [];

                        if (!empty($_GET['origin'])) {
                            $sql .= " AND origin LIKE :origin";
                            $params[':origin'] = "%" . $_GET['origin'] . "%";
                        }
                        if (!empty($_GET['destination'])) {
                            $sql .= " AND destination LIKE :destination";
                            $params[':destination'] = "%" . $_GET['destination'] . "%";
                        }
                        if (!empty($_GET['date'])) {
                            $sql .= " AND DATE(departure_time) = :date";
                            $params[':date'] = $_GET['date'];
                        }

                        $sql .= " ORDER BY departure_time ASC";

                        $stmt = $conn->prepare($sql);
                        $stmt->execute($params);
                        $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if ($flights) {
                            foreach ($flights as $flight) {
                                echo "<tr>";
                                echo "<td><span style='font-weight: 600; color: #0f4c75;'>" . htmlspecialchars($flight['origin']) . "</span></td>";
                                echo "<td><span style='font-weight: 600; color: #0f4c75;'>" . htmlspecialchars($flight['destination']) . "</span></td>";
                                echo "<td>" . date('M j, Y - H:i', strtotime($flight['departure_time'])) . "</td>";
                                echo "<td>" . date('M j, Y - H:i', strtotime($flight['arrival_time'])) . "</td>";
                                echo "<td><span class='badge confirmed' style='font-size: 1rem;'>$" . number_format($flight['price'], 2) . "</span></td>";
                                echo "<td>";
                                echo "<a href='booking.php?flight_id=" . $flight['id'] . "' class='btn' style='padding: 8px 20px; font-size: 0.9rem; margin-right: 5px;'><i class='fas fa-ticket-alt'></i> Book</a>";

                                // Show Update/Delete for Admins
                                if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                                    echo "<a href='admin_edit_flight.php?id=" . $flight['id'] . "' class='btn' style='padding: 8px 15px; font-size: 0.9rem; background: #f39c12; margin-right: 5px;'><i class='fas fa-edit'></i></a>";
                                    echo "<form method='POST' action='admin_delete_flight.php' style='display:inline;' onsubmit='return confirm(\"Are you sure you want to delete this flight?\");'>";
                                    echo "<input type='hidden' name='flight_id' value='" . $flight['id'] . "'>";
                                    echo "<button type='submit' class='btn' style='padding: 8px 15px; font-size: 0.9rem; background: #dc3545;'><i class='fas fa-trash'></i></button>";
                                    echo "</form>";
                                }

                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align: center; padding: 40px; color: #777;'>No flights available at the moment.</td></tr>";
                        }
                    } catch (PDOException $e) {
                        echo "<tr><td colspan='6' style='color: red;'>Error: " . $e->getMessage() . "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Travel Agency. All rights reserved.</p>
        <div class="social-icons">
            <i class="fab fa-facebook"></i>
            <i class="fab fa-twitter"></i>
            <i class="fab fa-instagram"></i>
        </div>
    </footer>
</body>

</html>