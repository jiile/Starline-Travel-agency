<?php
// Description: This page allows Admin to manage users.
require_once 'config/db.php';
session_start();

// Check if logged in user is Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// Fetch all users
try {
    $stmt = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Management - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav>
        <a href="index.php" class="logo">Admin Panel</a>
        <ul>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="flights.php">Flight Management</a></li>
            <li><a href="logout.php" class="nav-btn" style="background-color: #ff7e67;">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h1 style="margin-bottom: 20px;"><i class="fas fa-users-cog"></i> User Management</h1>

        <?php if (isset($_GET['message'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo htmlspecialchars($_GET['message']); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td>#
                                <?php echo $user['id']; ?>
                            </td>
                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($user['username']); ?>
                                </strong>
                                <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                    <span
                                        style="background: #e2e6ea; border-radius: 4px; padding: 2px 5px; font-size: 0.8rem; margin-left: 5px;">(You)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($user['email']); ?>
                            </td>
                            <td>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <form method="POST" action="admin_update_role.php"
                                        style="display:inline-flex; align-items:center; gap:5px;">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <select name="role" onchange="this.form.submit()"
                                            style="padding: 2px 5px; border-radius: 4px; border: 1px solid #ddd; font-size: 0.8rem; cursor: pointer;">
                                            <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User
                                            </option>
                                            <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin
                                            </option>
                                        </select>
                                    </form>
                                <?php else: ?>
                                    <span class="badge confirmed" style="background-color: #f39c12; color: white;">Admin</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                            </td>
                            <td>
                                <?php if ($user['id'] != $_SESSION['user_id']): // Admin cannot delete themselves ?>
                                    <form method="POST" action="admin_delete_user.php" style="display:inline;"
                                        onsubmit="return confirm('Are you sure you want to delete this user? This will delete all their data and tickets.');">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" class="btn"
                                            style="padding: 5px 10px; font-size: 0.8rem; background: #dc3545;"><i
                                                class="fas fa-trash"></i> Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 0.9rem;">--</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>