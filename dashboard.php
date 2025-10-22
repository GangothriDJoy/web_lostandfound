<?php
session_start();
include 'config.php';

// Check if user is logged in and has 'user' role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: loginregister.html");
    exit;
}

// Fetch session variables
$name = $_SESSION['name'];
$email = $_SESSION['email'];

// Fetch user's items from database
$stmt = $conn->prepare("SELECT * FROM items WHERE email = :email ORDER BY id DESC");
$stmt->execute([':email' => $email]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - Lost & Found</title>
    <link rel="stylesheet" href="./dashboard.css">
</head>
<body>
    <nav>
        <div class="nav-container">
            <div class="logo">🔍 Lost & Found</div>
            <ul class="nav-links">
                <li><a href="homepage.html">Home</a></li>
                <li><a href="browse.html">Browse Items</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="welcome">
            <h1>Welcome back, <?php echo htmlspecialchars($name); ?>! 👋</h1>
            <p>Manage your lost and found reports from your dashboard</p>
        </div>

        <div class="reports-section">
            <h2>My Reports</h2>
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Location</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($items)): ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                <td><?php echo htmlspecialchars($item['category']); ?></td>
                                <td><?php echo htmlspecialchars($item['status']); ?></td>
                                <td><?php echo htmlspecialchars($item['location']); ?></td>
                                <td><?php echo htmlspecialchars($item['date_reported']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No reports yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
