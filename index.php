<?php
// Description: This is the Home Page with a Premium design.
require_once 'config/db.php';
session_start();

// Language Toggle Logic
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

$curr_lang = $_SESSION['lang'];
if ($curr_lang == 'so') {
    include 'lang/so.php';
} else {
    include 'lang/en.php';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['welcome']; ?> - Travel Agency</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo"><i class="fas fa-plane-departure"></i> Travel Agency</a>
        <ul>
            <li><a href="index.php"><?php echo $lang['home']; ?></a></li>
            <li><a href="flights.php"><?php echo $lang['flights']; ?></a></li>
            <li><a href="about.php"><?php echo $lang['about']; ?></a></li>
            <li><a href="contact.php"><?php echo $lang['contact']; ?></a></li>

            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li><a href="admin_dashboard.php"><?php echo $lang['admin_panel']; ?></a></li>
                <?php else: ?>
                    <li><a href="dashboard.php"><?php echo $lang['dashboard']; ?></a></li>
                    <li><a href="profile.php"><?php echo $lang['profile']; ?></a></li>
                <?php endif; ?>
                <li><a href="logout.php" class="nav-btn" style="background-color: #ff7e67;"><i
                            class="fas fa-sign-out-alt"></i> <?php echo $lang['logout']; ?></a></li>
            <?php else: ?>
                <li><a href="login.php" class="nav-btn"><i class="fas fa-sign-in-alt"></i> <?php echo $lang['login']; ?></a>
                </li>
            <?php endif; ?>

            <!-- Language Toggle (Dropdown) - Moved to End -->
            <li style="margin-left: 15px;">
                <form action="" method="GET" style="margin: 0; display: inline-block;">
                    <!-- Preserve existing search params if any -->
                    <?php if (isset($_GET['search_origin'])): ?>
                        <input type="hidden" name="search_origin"
                            value="<?php echo htmlspecialchars($_GET['search_origin']); ?>">
                    <?php endif; ?>
                    <?php if (isset($_GET['search_dest'])): ?>
                        <input type="hidden" name="search_dest"
                            value="<?php echo htmlspecialchars($_GET['search_dest']); ?>">
                    <?php endif; ?>

                    <select name="lang" onchange="this.form.submit()"
                        style="padding: 8px 12px; border-radius: 20px; border: 1px solid #ddd; background: #f8f9fa; color: #333; font-family: inherit; cursor: pointer; font-size: 0.9rem; outline: none; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <option value="en" <?php echo $_SESSION['lang'] == 'en' ? 'selected' : ''; ?>>🇬🇧 English
                        </option>
                        <option value="so" <?php echo $_SESSION['lang'] == 'so' ? 'selected' : ''; ?>>🇸🇴 Soomaali
                        </option>
                    </select>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <header
        style="background-image: linear-gradient(rgba(15, 76, 117, 0.8), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80'); background-size: cover; background-position: center; color: white; padding: 100px 20px; text-align: center; border-radius: 0 0 50px 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
        <h1 style="font-size: 3.5rem; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); color: white;">
            <?php echo $lang['welcome']; ?>
        </h1>
        <p style="font-size: 1.3rem; max-width: 600px; margin: 0 auto 40px auto; opacity: 0.9;">
            <?php echo $lang['hero_desc']; ?>
        </p>

        <!-- Search Form -->
        <div
            style="max-width: 800px; margin: 0 auto; background: rgba(255, 255, 255, 0.95); padding: 30px; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.2);">
            <form action="index.php" method="GET"
                style="display: flex; flex-wrap: wrap; gap: 15px; justify-content: center;">
                <div style="flex: 1 1 200px; position: relative;">
                    <i class="fas fa-plane-departure"
                        style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #777;"></i>
                    <input type="text" name="search_origin"
                        placeholder="<?php echo $lang['search_placeholder_from']; ?>"
                        value="<?php echo isset($_GET['search_origin']) ? htmlspecialchars($_GET['search_origin']) : ''; ?>"
                        style="width: 100%; padding: 15px 15px 15px 45px; border: 1px solid #ddd; border-radius: 10px; font-size: 1rem; outline: none; box-sizing: border-box;">
                </div>
                <div style="flex: 1 1 200px; position: relative;">
                    <i class="fas fa-plane-arrival"
                        style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #777;"></i>
                    <input type="text" name="search_dest" placeholder="<?php echo $lang['search_placeholder_to']; ?>"
                        value="<?php echo isset($_GET['search_dest']) ? htmlspecialchars($_GET['search_dest']) : ''; ?>"
                        style="width: 100%; padding: 15px 15px 15px 45px; border: 1px solid #ddd; border-radius: 10px; font-size: 1rem; outline: none; box-sizing: border-box;">
                </div>
                <button type="submit" class="btn"
                    style="padding: 15px 30px; border-radius: 10px; font-weight: bold; flex: 0 0 auto;">
                    <i class="fas fa-search"></i> <?php echo $lang['search_btn']; ?>
                </button>
            </form>
        </div>
    </header>

    <div class="container">
        <h2 style="text-align: center; margin: 60px 0 40px 0; font-size: 2.5rem;">
            <i class="fas fa-plane" style="color: var(--primary-color);"></i>
            <?php echo (isset($_GET['search_origin']) || isset($_GET['search_dest'])) ? $lang['search_results'] : $lang['latest_flights']; ?>
        </h2>

        <div class="card-grid">
            <?php
            // Fetch flights based on search or show latest
            try {
                if (isset($_GET['search_origin']) || isset($_GET['search_dest'])) {
                    $search_origin = isset($_GET['search_origin']) ? trim($_GET['search_origin']) : '';
                    $search_dest = isset($_GET['search_dest']) ? trim($_GET['search_dest']) : '';

                    $sql = "SELECT * FROM flights WHERE 1=1";
                    $params = [];

                    if (!empty($search_origin)) {
                        $sql .= " AND origin LIKE :origin";
                        $params[':origin'] = "%$search_origin%";
                    }
                    if (!empty($search_dest)) {
                        $sql .= " AND destination LIKE :dest";
                        $params[':dest'] = "%$search_dest%";
                    }

                    $sql .= " ORDER BY departure_time ASC";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute($params);
                } else {
                    $sql = "SELECT * FROM flights ORDER BY departure_time ASC LIMIT 3";
                    $stmt = $conn->query($sql);
                }

                $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($flights) {
                    foreach ($flights as $flight) {
                        echo "<div class='card' style='text-align: center;'>";
                        echo "<div style='font-size: 3rem; color: #bbe1fa; margin-bottom: 20px;'><i class='fas fa-plane-up'></i></div>";
                        echo "<h3 style='margin-bottom: 10px;'>" . htmlspecialchars($flight['origin']) . " <i class='fas fa-arrow-right' style='font-size: 0.8rem; color: #999;'></i> " . htmlspecialchars($flight['destination']) . "</h3>";
                        echo "<p style='font-size: 1.5rem; color: #ff7e67; font-weight: bold; margin-bottom: 10px;'>$" . number_format($flight['price'], 2) . "</p>";
                        echo "<p style='color: #666; margin-bottom: 20px;'><i class='far fa-clock'></i> " . date('M j, H:i', strtotime($flight['departure_time'])) . "</p>";
                        echo "<a href='booking.php?flight_id=" . $flight['id'] . "' class='btn'><i class='fas fa-ticket-alt'></i> " . $lang['book_ticket'] . "</a>";
                        echo "</div>";
                    }
                } else {
                    if (isset($_GET['search_origin']) || isset($_GET['search_dest'])) {
                        echo "<p style='text-align: center; width: 100%; font-size: 1.2rem; color: #777;'>" . $lang['no_results'] . "</p>";
                        echo "<div style='text-align: center; width: 100%; margin-top: 20px;'><a href='index.php' class='btn btn-secondary'>" . $lang['view_all'] . "</a></div>";
                    } else {
                        echo "<p style='text-align: center; width: 100%;'>" . $lang['no_flights'] . "</p>";
                    }
                }
            } catch (PDOException $e) {
                echo "<p>Error: " . $e->getMessage() . "</p>";
            }
            ?>
        </div>
    </div>

    <!-- Testimonials Section -->
    <section class="testimonials" style="padding: 50px 0; background: #f8f9fa;">
        <div class="container">
            <h2 style="text-align: center; margin-bottom: 40px; color: #333;">
                <i class="fas fa-quote-left" style="color: #ff7e67; margin-right: 10px;"></i>
                <?php echo isset($lang['testimonials']) ? $lang['testimonials'] : 'What Travelers Say'; ?>
            </h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <?php
                try {
                    // Fetch top 3 latest 4-5 star reviews
                    $reviewStmt = $conn->query("
                        SELECT r.rating, r.comment, u.username, r.created_at 
                        FROM reviews r 
                        JOIN users u ON r.user_id = u.id 
                        WHERE r.rating >= 4 
                        ORDER BY r.created_at DESC 
                        LIMIT 3
                    ");
                    $reviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);

                    if (count($reviews) > 0) {
                        foreach ($reviews as $review) {
                            echo '<div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">';
                            echo '<div style="margin-bottom: 15px; color: #ffc107;">';
                            for ($i = 0; $i < 5; $i++) {
                                if ($i < $review['rating']) {
                                    echo '<i class="fas fa-star"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            echo '</div>';
                            echo '<p style="font-style: italic; color: #555; margin-bottom: 20px;">"' . htmlspecialchars($review['comment']) . '"</p>';
                            echo '<div style="display: flex; align-items: center; gap: 10px;">';
                            echo '<div style="width: 40px; height: 40px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #777;">' . strtoupper(substr($review['username'], 0, 1)) . '</div>';
                            echo '<div>';
                            echo '<strong style="display: block; color: #333;">' . htmlspecialchars($review['username']) . '</strong>';
                            echo '<span style="font-size: 0.8rem; color: #999;">Verified Traveler</span>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p style="text-align: center; grid-column: 1/-1;">No reviews yet.</p>';
                    }
                } catch (PDOException $e) {
                    // Silent fail or log
                }
                ?>
            </div>
        </div>
    </section>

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