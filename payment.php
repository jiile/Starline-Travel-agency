<?php
// Description: Simulated Payment Gateway.
require_once 'config/db.php';
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = $_GET['booking_id'] ?? null;
$message = "";

if (!$booking_id) {
    header("Location: dashboard.php");
    exit();
}

// Fetch booking & flight details
try {
    $stmt = $conn->prepare("
        SELECT b.*, f.price as flight_base_price, f.origin, f.destination 
        FROM bookings b 
        JOIN flights f ON b.flight_id = f.id 
        WHERE b.id = :id AND b.user_id = :user_id
    ");
    $stmt->execute([':id' => $booking_id, ':user_id' => $_SESSION['user_id']]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        die("Booking not found or access denied.");
    }

    // Use specific ticket price if available (for Business Class etc), else base price
    $final_amount = !empty($booking['ticket_price']) ? $booking['ticket_price'] : $booking['flight_base_price'];

    // If already paid
    if ($booking['status'] === 'confirmed') {
        header("Location: tickets.php?booking_id=" . $booking_id);
        exit();
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Process Payment
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_method = $_POST['payment_method']; // 'credit_card' or 'mobile_money'
    $amount = $final_amount;
    $transaction_id = "TXN" . strtoupper(uniqid());

    try {
        // Simulate processing...
        sleep(1); // Fake delay

        $update = $conn->prepare("UPDATE bookings SET status = 'pending', payment_method = :pm, transaction_id = :tid, paid_amount = :amt WHERE id = :id");
        $update->execute([
            ':pm' => $payment_method,
            ':tid' => $transaction_id,
            ':amt' => $amount,
            ':id' => $booking_id
        ]);

        header("Location: tickets.php?booking_id=" . $booking_id . "&payment_success=1");
        exit();
    } catch (PDOException $e) {
        $message = "Payment failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment - Travel Agency</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo"><i class="fas fa-plane-departure"></i> Travel Agency</a>
        <ul>
            <li><a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to
                    Dashboard</a></li>
        </ul>
    </nav>

    <div class="container">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="margin-bottom: 10px; font-size: 2.5rem;">Secure Checkout</h1>
            <p style="color: #777; font-size: 1.2rem;">Complete your booking for
                <strong><?php echo htmlspecialchars($booking['destination']); ?></strong>
            </p>
        </div>

        <div class="payment-wrapper">
            <!-- Left Column: Payment Methods -->
            <div class="payment-card">
                <h2 style="font-size: 1.8rem; margin-bottom: 30px; font-weight: 800;"><i class="fas fa-wallet"></i>
                    Select Payment Method</h2>

                <?php if ($message): ?>
                    <div
                        style="background: #ffebee; color: #c0392b; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 5px solid #c0392b; font-size: 1.1rem; font-weight: bold;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="payForm" onsubmit="return showProcessing()">
                    <input type="hidden" name="payment_method" id="selectedMethod" value="credit_card">

                    <!-- Option: Credit Card -->
                    <div class="method-option active" onclick="selectMethod('credit_card', this)">
                        <i class="fab fa-cc-visa method-icon"></i>
                        <div style="flex-grow: 1;">
                            <strong style="font-size: 1.2rem;">Credit / Debit Card</strong><br>
                            <span style="font-size: 0.95rem; color: #777;">Visa, Mastercard, Amex</span>
                        </div>
                        <div class="check-circle">
                            <i class="fas fa-check-circle"
                                style="color: var(--secondary-color); font-size: 1.5rem;"></i>
                        </div>
                    </div>

                    <!-- Option: Mobile Money -->
                    <div class="method-option" onclick="selectMethod('mobile_money', this)">
                        <i class="fas fa-mobile-alt method-icon"></i>
                        <div style="flex-grow: 1;">
                            <strong style="font-size: 1.2rem;">Mobile Money</strong><br>
                            <span style="font-size: 0.95rem; color: #777;">EVC Plus, Zaad, Sahal</span>
                        </div>
                        <div class="check-circle" style="display: none;">
                            <i class="fas fa-check-circle"
                                style="color: var(--secondary-color); font-size: 1.5rem;"></i>
                        </div>
                    </div>

                    <!-- Credit Card Form -->
                    <div id="card-form" class="payment-form active">
                        <div class="form-group">
                            <label>Card Number</label>
                            <div class="input-icon-wrapper">
                                <input type="text" class="form-control" placeholder="0000 0000 0000 0000">
                                <i class="far fa-credit-card"></i>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Expiry Date</label>
                                <div class="input-icon-wrapper">
                                    <input type="text" class="form-control" placeholder="MM / YY">
                                    <i class="far fa-calendar"></i>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>CVC / CVV</label>
                                <div class="input-icon-wrapper">
                                    <input type="text" class="form-control" placeholder="123">
                                    <i class="fas fa-lock"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Form -->
                    <div id="mobile-form" class="payment-form">
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <div class="input-icon-wrapper">
                                <input type="text" class="form-control" placeholder="+252 61 XXX XXXX">
                                <i class="fas fa-phone"></i>
                            </div>
                            <p style="margin-top: 15px; color: #666; font-size: 1rem;">
                                <i class="fas fa-info-circle"></i> Check your phone for a PIN prompt.
                            </p>
                        </div>
                    </div>

                    <button type="submit" class="btn" id="payButton"
                        style="width: 100%; margin-top: 40px; padding: 20px; font-size: 1.3rem; justify-content: center; font-weight: 800;">
                        <span>Pay $<?php echo number_format($final_amount, 2); ?></span> <i
                            class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                    </button>

                    <div style="text-align: center; margin-top: 25px; color: #888;">
                        <i class="fas fa-lock"></i> SSL Encrypted Transaction
                    </div>
                </form>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="payment-card order-summary-card">
                <div class="summary-header">
                    <h2 style="font-size: 1.5rem;"><i class="fas fa-receipt"></i> Order Summary</h2>
                </div>

                <div class="summary-row">
                    <span>Passenger</span>
                    <strong style="color: #2d3748;"><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                </div>

                <div class="summary-row">
                    <span>Route</span>
                    <strong style="color: #2d3748;">
                        <?php echo htmlspecialchars($booking['origin']); ?> <i class="fas fa-long-arrow-alt-right"></i>
                        <?php echo htmlspecialchars($booking['destination']); ?>
                    </strong>
                </div>

                <div class="summary-row">
                    <span>Date</span>
                    <strong
                        style="color: #2d3748;"><?php echo date('d M Y', strtotime($booking['booking_date'])); ?></strong>
                </div>

                <div class="summary-row">
                    <span>Time</span>
                    <strong
                        style="color: #2d3748;"><?php echo date('H:i', strtotime($booking['booking_date'])); ?></strong>
                </div>

                <div class="summary-total">
                    <span>Total</span>
                    <span>$<?php echo number_format($final_amount, 2); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Processing Overlay -->
    <div id="processingOverlay"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.95); z-index: 9999; justify-content: center; align-items: center; flex-direction: column;">
        <div style="font-size: 5rem; color: var(--secondary-color); margin-bottom: 20px;">
            <i class="fas fa-circle-notch fa-spin"></i>
        </div>
        <h2 style="color: var(--primary-color); font-size: 2rem;">Processing Payment...</h2>
        <p style="font-size: 1.2rem; color: #666; margin-top: 10px;">Please do not close this window.</p>
    </div>

    <script>
        function selectMethod(method, element) {
            // Update hidden input
            document.getElementById('selectedMethod').value = method;

            // Visual updates
            document.querySelectorAll('.method-option').forEach(el => {
                el.classList.remove('active');
                el.querySelector('.check-circle').style.display = 'none';
            });
            element.classList.add('active');
            element.querySelector('.check-circle').style.display = 'block';

            // Show relevant form
            document.querySelectorAll('.payment-form').forEach(el => el.classList.remove('active'));
            if (method === 'credit_card') {
                document.getElementById('card-form').classList.add('active');
            } else {
                document.getElementById('mobile-form').classList.add('active');
            }
        }

        function showProcessing() {
            const btn = document.getElementById('payButton');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.style.opacity = '0.7';
            btn.disabled = true;

            document.getElementById('processingOverlay').style.display = 'flex';
            return true;
        }
    </script>
</body>

</html>