<?php
// Description: This page handles ticket booking.
require_once 'config/db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$flight = null;
$occupied_seats = [];

// If flight ID is provided
if (isset($_GET['flight_id'])) {
    $flight_id = $_GET['flight_id'];

    try {
        // Fetch Flight Details
        $stmt = $conn->prepare("SELECT * FROM bookings WHERE flight_id = :flight_id AND status != 'cancelled'");
        $stmt->execute([':flight_id' => $flight_id]);
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($bookings as $booking) {
            if (!empty($booking['seat_number'])) {
                $occupied_seats[] = $booking['seat_number'];
            }
        }

        $stmt = $conn->prepare("SELECT * FROM flights WHERE id = :id");
        $stmt->execute([':id' => $flight_id]);
        $flight = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// When booking is confirmed (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_booking'])) {
    $flight_id = $_POST['flight_id'];
    $user_id = $_SESSION['user_id'];
    $seat_number = $_POST['seat_number'] ?? null;

    if (empty($seat_number)) {
        $message = "Please select a seat.";
    } else {
        try {
            // Check if seat is already taken (Race condition check)
            $check = $conn->prepare("SELECT id FROM bookings WHERE flight_id = :fid AND seat_number = :seat AND status != 'cancelled'");
            $check->execute([':fid' => $flight_id, ':seat' => $seat_number]);

            if ($check->rowCount() > 0) {
                $message = "Sorry, seat $seat_number was just booked by someone else. Please choose another.";
                // Refresh occupied seats
                $occupied_seats[] = $seat_number;
            } else {
                // Determine Class and Price
                $stmt = $conn->prepare("SELECT * FROM flights WHERE id = :id");
                $stmt->execute([':id' => $flight_id]);
                $flight = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$flight) {
                    throw new Exception("Flight not found.");
                }

                // Rows 1-2 are Business Class (approx 1.5x price)
                $row_num = (int) preg_replace('/[^0-9]/', '', $seat_number);
                $final_price = $flight['price'];
                $is_business = false;

                if ($row_num <= 2) {
                    $final_price = $flight['price'] * 1.5;
                    $is_business = true;
                }

                // Insert booking with TICKET_PRICE
                $sql = "INSERT INTO bookings (user_id, flight_id, status, seat_number, ticket_price) VALUES (:user_id, :flight_id, 'pending_payment', :seat_number, :ticket_price) RETURNING id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':user_id' => $user_id,
                    ':flight_id' => $flight_id,
                    ':seat_number' => $seat_number,
                    ':ticket_price' => $final_price
                ]);

                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $booking_id = $result['id'];

                header("Location: payment.php?booking_id=" . $booking_id);
                exit();
            }
        } catch (PDOException $e) {
            $message = "Error occurred while booking: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Confirm Booking - Travel Agency</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo">Travel Agency</a>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card"
            style="max-width: 900px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1.2fr; gap: 30px;">

            <!-- Flight Info Column -->
            <div>
                <h1>Confirm Your Flight</h1>
                <?php if ($message): ?>
                    <div
                        style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($flight): ?>
                    <div style="background: #f9f9f9; padding: 25px; border-radius: 12px; border: 1px solid #eee;">
                        <h3 style="margin-bottom: 20px; font-size: 1.5rem; color: #333;">
                            <i class="fas fa-plane-departure" style="color: #007bff;"></i>
                            <?php echo htmlspecialchars($flight['origin']) . " <i class='fas fa-long-arrow-alt-right'></i> " . htmlspecialchars($flight['destination']); ?>
                        </h3>
                        <p style="margin-bottom: 10px; font-size: 1.1rem;">
                            <strong>Date:</strong>
                            <?php echo date('D, M j, Y', strtotime($flight['departure_time'])); ?>
                        </p>
                        <p style="margin-bottom: 10px; font-size: 1.1rem;">
                            <strong>Time:</strong>
                            <?php echo date('H:i', strtotime($flight['departure_time'])); ?>
                        </p>
                        <p style="margin-bottom: 20px; font-size: 1.2rem; color: #28a745; font-weight: bold;">
                            $<?php echo number_format($flight['price'], 2); ?>/seat
                        </p>

                        <div style="padding: 15px; background: #e9ecef; border-radius: 8px;">
                            <strong>Selected Seat:</strong> <span id="display-seat"
                                style="font-weight: bold; color: #007bff;">None</span>
                        </div>
                    </div>

                    <form action="booking.php" method="POST" id="booking-form" style="margin-top: 30px;">
                        <input type="hidden" name="flight_id" value="<?php echo $flight['id']; ?>">
                        <input type="hidden" name="seat_number" id="seat_number_input" required>
                        <button type="submit" name="confirm_booking" class="btn"
                            style="width: 100%; padding: 15px; font-size: 1.1rem;">Proceed to Payment</button>
                        <a href="flights.php" class="btn btn-secondary"
                            style="margin-top: 10px; display: block; text-align: center; background: #6c757d;">Cancel</a>
                    </form>
                <?php else: ?>
                    <p>Flight not found.</p>
                <?php endif; ?>
            </div>

            <!-- Seat Map Column -->
            <div style="border-left: 2px dashed #ddd; padding-left: 30px;">
                <h2 style="text-align: center; margin-bottom: 20px;">Select Your Seat</h2>

                <div class="seat-map-container">
                    <div class="plane-fuselage">
                        <div class="cockpit-window"></div>

                        <!-- Seat Rows -->
                        <?php
                        $rows = 8; // Number of rows
                        $cols_left = ['A', 'B'];
                        $cols_right = ['C', 'D'];

                        for ($i = 1; $i <= $rows; $i++) {
                            echo '<div class="seat-row">';

                            // Determine if Business Class (Rows 1-2)
                            $is_business_row = ($i <= 2);
                            $seat_type_class = $is_business_row ? 'business' : '';

                            // Left Side
                            echo '<div class="seat-group">';
                            foreach ($cols_left as $col) {
                                $seat_id = $i . $col;
                                $status_class = in_array($seat_id, $occupied_seats) ? 'occupied' : '';
                                // Add business class to seat
                                echo "<div class='seat $status_class $seat_type_class' data-seat='$seat_id' data-type='" . ($is_business_row ? 'business' : 'economy') . "'>$seat_id</div>";
                            }
                            echo '</div>'; // End group
                        
                            echo '<div class="aisle">' . $i . '</div>';

                            // Right Side
                            echo '<div class="seat-group">';
                            foreach ($cols_right as $col) {
                                $seat_id = $i . $col;
                                $status_class = in_array($seat_id, $occupied_seats) ? 'occupied' : '';
                                echo "<div class='seat $status_class $seat_type_class' data-seat='$seat_id' data-type='" . ($is_business_row ? 'business' : 'economy') . "'>$seat_id</div>";
                            }
                            echo '</div>'; // End group
                        
                            echo '</div>'; // End row
                        }
                        ?>
                    </div>

                    <div class="seat-legend">
                        <div class="legend-item">
                            <div class="legend-box available"></div> Economy
                        </div>
                        <div class="legend-item">
                            <div class="legend-box business"></div> Business
                        </div>
                        <div class="legend-item">
                            <div class="legend-box selected"></div> Selected
                        </div>
                        <div class="legend-item">
                            <div class="legend-box occupied"></div> Occupied
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const seats = document.querySelectorAll('.seat:not(.occupied)');
        const seatInput = document.getElementById('seat_number_input');
        const displaySeat = document.getElementById('display-seat');

        // Flight Base Price from PHP
        const basePrice = <?php echo floatval($flight['price']); ?>;
        const priceDisplay = document.querySelector('p[style*="font-weight: bold;"]');

        seats.forEach(seat => {
            seat.addEventListener('click', () => {
                // Deselect all
                seats.forEach(s => s.classList.remove('selected'));

                // Select clicked
                seat.classList.add('selected');

                // Update input
                const seatVal = seat.getAttribute('data-seat');
                const seatType = seat.getAttribute('data-type');

                seatInput.value = seatVal;

                // Calculate Price
                let finalPrice = basePrice;
                let typeLabel = "Economy";
                let priceHtml = "";

                if (seatType === 'business') {
                    finalPrice = basePrice * 1.5;
                    typeLabel = "Business Class";
                    displaySeat.innerHTML = seatVal + " <span class='badge' style='background: #ffd700; color: #333; margin-left:5px;'>Business</span>";

                    // Show breakdown clearly
                    priceHtml = "<span style='color: #888; font-size: 0.9rem; text-decoration: line-through;'>$" + basePrice.toFixed(2) + "</span> ";
                    priceHtml += "<span style='color: #28a745; font-size: 1.4rem;'>$" + finalPrice.toFixed(2) + "</span> <span style='font-size: 0.9rem; color: #666;'>(Bus. Class)</span>";
                } else {
                    displaySeat.innerText = seatVal;
                    priceHtml = "<span style='color: #28a745; font-size: 1.4rem;'>$" + finalPrice.toFixed(2) + "</span>";
                }

                // Update Price Display visually
                priceDisplay.innerHTML = priceHtml;
            });
        });

        // Form Validation on Submit
        document.getElementById('booking-form').addEventListener('submit', function (e) {
            if (!seatInput.value) {
                e.preventDefault();
                alert('Please select a seat on the map before proceeding.');

                // Highlight map instructions
                document.querySelector('.plane-fuselage').style.boxShadow = "0 0 20px rgba(220, 53, 69, 0.5)";
                setTimeout(() => {
                    document.querySelector('.plane-fuselage').style.boxShadow = "0 15px 40px rgba(0,0,0,0.1)";
                }, 1000);
            }
        });
    </script>
</body>

</html>