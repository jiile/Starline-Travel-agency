<?php
// Description: This page displays ticket details.
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$ticket = null;

if (isset($_GET['id']) || isset($_GET['booking_id'])) {
    $booking_id = $_GET['id'] ?? $_GET['booking_id'];
    $user_id = $_SESSION['user_id'];

    try {
        // Check if this ticket belongs to the current user
        $sql = "SELECT b.id, u.username, u.email, f.origin, f.destination, f.departure_time, f.arrival_time, f.price, b.status, b.seat_number 
                FROM bookings b 
                JOIN users u ON b.user_id = u.id 
                JOIN flights f ON b.flight_id = f.id 
                WHERE b.id = :booking_id AND b.user_id = :user_id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([':booking_id' => $booking_id, ':user_id' => $user_id]);
        $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Boarding Pass - Travel Agency</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- html2pdf Local -->
    <script src="assets/js/html2pdf.bundle.min.js"></script>
    <!-- Barcode Font -->
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+39&display=swap" rel="stylesheet">
</head>

<body>
    <nav class="no-print">
        <a href="index.php" class="logo"><i class="fas fa-plane-departure"></i> Travel Agency</a>
        <ul>
            <li><a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to
                    Dashboard</a></li>
        </ul>
    </nav>

    <div class="container">
        <?php if ($ticket): ?>
            <?php if (isset($_GET['payment_success'])): ?>
                <div class="no-print" style="margin-bottom: 30px; text-align: center;">
                    <div
                        style="background: #e3fcef; color: #155724; padding: 20px; border-radius: 15px; display: inline-flex; align-items: center; gap: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <i class="fas fa-check-circle" style="font-size: 2rem;"></i>
                        <div style="text-align: left;">
                            <h3 style="margin: 0;">Payment Successful!</h3>
                            <span style="font-size: 0.9rem;">Your boarding pass is ready. Please download or print it
                                below.</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($ticket['status'] === 'pending_payment'): ?>
                <div class="card" style="text-align: center; padding: 50px;">
                    <h1 style="color: orange; margin-bottom: 20px;">Payment Pending</h1>
                    <p style="font-size: 1.2rem;">Please complete your payment to confirm the ticket.</p>
                    <br>
                    <a href="payment.php?booking_id=<?php echo $ticket['id']; ?>" class="btn">Pay Now</a>
                </div>
            <?php elseif ($ticket['status'] === 'pending'): ?>
                <div class="card" style="text-align: center; padding: 50px;">
                    <h1 style="color: grey; margin-bottom: 20px;"><i class="fas fa-clock"></i> Review Pending</h1>
                    <p style="font-size: 1.2rem;">Your ticket is currently being reviewed by our team.</p>
                    <p>Please check back shortly.</p>
                    <br>
                    <a href="dashboard.php" class="btn btn-secondary">Go Back</a>
                </div>
            <?php elseif ($ticket['status'] === 'cancelled'): ?>
                <div class="card" style="text-align: center; padding: 50px;">
                    <h1 style="color: #dc3545; margin-bottom: 20px;"><i class="fas fa-times-circle"></i> Booking Cancelled</h1>
                    <p style="font-size: 1.2rem;">This booking has been cancelled or rejected.</p>
                    <p>Please contact support for more details.</p>
                    <br>
                    <a href="dashboard.php" class="btn btn-secondary">Go Back</a>
                </div>
            <?php else: ?>
                <!-- Confirmed Boarding Pass -->

                <div style="text-align: center; margin-bottom: 30px;" class="no-print">
                    <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Your Boarding Pass</h1>
                    <p style="color: #777;">Ready for takeoff! Download or print your pass.</p>
                </div>

                <!-- BOARDING PASS ELEMENT TO BE PRINTED/DOWNLOADED -->
                <div class="boarding-pass-container" id="ticket-content">
                    <div class="boarding-pass">
                        <!-- Main Section -->
                        <div class="pass-main">
                            <div class="pass-header">
                                <div class="airline-logo">
                                    <i class="fas fa-plane-departure" style="color: var(--secondary-color);"></i> Travel Agency
                                </div>
                                <?php
                                $seat_row = (int) preg_replace('/[^0-9]/', '', $ticket['seat_number'] ?? '99');
                                $class_name = ($seat_row <= 2 && !empty($ticket['seat_number'])) ? 'Business Class' : 'Economy Class';
                                $class_style = ($class_name == 'Business Class') ? 'color: #d4af37; font-weight: bold;' : '';
                                ?>
                                <span class="pass-class" style="<?php echo $class_style; ?>"><?php echo $class_name; ?></span>
                            </div>

                            <div class="flight-route">
                                <div style="text-align: left;">
                                    <div class="city-code"><?php echo strtoupper(substr($ticket['origin'], 0, 3)); ?></div>
                                    <div class="city-name"><?php echo htmlspecialchars($ticket['origin']); ?></div>
                                </div>
                                <div class="flight-icon">
                                    <i class="fas fa-plane"></i>
                                </div>
                                <div style="text-align: right;">
                                    <div class="city-code"><?php echo strtoupper(substr($ticket['destination'], 0, 3)); ?></div>
                                    <div class="city-name"><?php echo htmlspecialchars($ticket['destination']); ?></div>
                                </div>
                            </div>

                            <div class="pass-details">
                                <div class="detail-item">
                                    <label>Passenger</label>
                                    <span><?php echo htmlspecialchars($ticket['username']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Flight Date</label>
                                    <span><?php echo date('d M Y', strtotime($ticket['departure_time'])); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Departure</label>
                                    <span><?php echo date('H:i', strtotime($ticket['departure_time'])); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Gate</label>
                                    <span>A-12</span> <!-- Placeholder -->
                                </div>
                                <div class="detail-item">
                                    <label>Seat</label>
                                    <span><?php echo !empty($ticket['seat_number']) ? $ticket['seat_number'] : '--'; ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Ticket ID</label>
                                    <span>#<?php echo $ticket['id']; ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Price</label>
                                    <span>$<?php echo number_format($ticket['price'], 2); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Status</label>
                                    <span style="color: #28a745; text-transform: uppercase;">Confirmed</span>
                                </div>
                            </div>

                            <div style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
                                <p style="font-size: 0.8rem; color: #777; margin: 0;">
                                    <i class="fas fa-info-circle"></i> <strong>Note:</strong> Gate closes 30 minutes before
                                    departure. Please verify your terminal.
                                </p>
                            </div>
                        </div>

                        <!-- Stub Section -->
                        <div class="pass-stub">
                            <div class="stub-header">
                                <div class="airline-logo" style="font-size: 1rem; justify-content: center;">
                                    <i class="fas fa-plane-departure"></i>
                                </div>
                                <span
                                    style="font-size: 0.8rem; font-weight: bold; color: #777; margin-top: 5px; display: block;">Boarding
                                    Pass</span>
                            </div>

                            <div
                                style="flex-grow: 1; display: flex; flex-direction: column; justify-content: center; gap: 15px;">
                                <div class="detail-item">
                                    <label>Passenger</label>
                                    <span style="font-size: 1rem;"><?php echo htmlspecialchars($ticket['username']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>From</label>
                                    <span
                                        style="font-size: 1rem;"><?php echo strtoupper(substr($ticket['origin'], 0, 3)); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>To</label>
                                    <span
                                        style="font-size: 1rem;"><?php echo strtoupper(substr($ticket['destination'], 0, 3)); ?></span>
                                </div>
                                <div class="detail-item">
                                    <label>Date</label>
                                    <span
                                        style="font-size: 1rem;"><?php echo date('M d', strtotime($ticket['departure_time'])); ?></span>
                                </div>
                            </div>

                            <div class="barcode"><?php echo "*INV-" . $ticket['id'] . "*"; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="no-print"
                    style="text-align: center; margin-top: 40px; display: flex; justify-content: center; gap: 20px;">
                    <button onclick="downloadPDF()" class="btn"
                        style="padding: 15px 30px; font-size: 1.1rem; background: var(--secondary-color);">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </button>
                    <button onclick="window.print()" class="btn btn-secondary"
                        style="padding: 15px 30px; font-size: 1.1rem; background: #e2e8f0; color: #4a5568;">
                        <i class="fas fa-print"></i> Print / Save as PDF
                    </button>
                </div>

                <script>
                    function downloadPDF() {
                        const element = document.getElementById('ticket-content');
                        const opt = {
                            margin: 10,
                            filename: 'Boarding_Pass_<?php echo $ticket['id']; ?>.pdf',
                            image: { type: 'jpeg', quality: 0.98 },
                            html2canvas: { scale: 2, useCORS: true },
                            jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
                        };

                        // Use html2pdf with the shorthand which is often more stable
                        // Show visible feedback
                        const btn = document.querySelector('button[onclick="downloadPDF()"]');
                        const originalText = btn.innerHTML;
                        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
                        btn.disabled = true;

                        html2pdf().from(element).set(opt).save()
                            .then(function () {
                                btn.innerHTML = originalText;
                                btn.disabled = false;
                            })
                            .catch(function (error) {
                                console.error('PDF Generation Error:', error);
                                alert('Error generating PDF. Please use the "Print / Save as PDF" button.');
                                btn.innerHTML = originalText;
                                btn.disabled = false;
                            });
                    }
                </script>

            <?php endif; ?>
        <?php else: ?>
            <p>Ticket not found or does not belong to you.</p>
        <?php endif; ?>
    </div>
</body>

</html>