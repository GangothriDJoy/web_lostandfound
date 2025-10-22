<?php
session_start();
include 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: loginregister.html");
    exit;
}

// Fetch admin info
$adminName = $_SESSION['name'];
$adminEmail = $_SESSION['email'];

// Fetch stats from database
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalItems = $conn->query("SELECT COUNT(*) FROM items")->fetchColumn();
$pendingItems = $conn->query("SELECT COUNT(*) FROM items WHERE status='Pending'")->fetchColumn();
$returnedItems = $conn->query("SELECT COUNT(*) FROM items WHERE status='Returned'")->fetchColumn();

// Fetch all reports
$reports = $conn->query("SELECT * FROM items ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch all users
$users = $conn->query("SELECT * FROM users ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Lost & Found</title>
    <link rel="stylesheet" href="./admindash.css">
</head>
<body>
<nav>
    <div class="nav-container">
        <div class="logo">🔍 Lost & Found</div>
        <ul class="nav-links">
            <li><a href="homepage.html">Home</a></li>
            <li><a href="browse.html">Browse Items</a></li>
            <li><a href="admindash.php">Admin</a></li>
            <li><span class="admin-badge">ADMIN</span></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="admin-header">
        <h1>👨‍💼 Welcome, <?php echo htmlspecialchars($adminName); ?>!</h1>
        <p>Manage all reports, users, and system statistics</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-number"><?php echo $totalUsers; ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-number"><?php echo $totalItems; ?></div>
            <div class="stat-label">Total Items</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-number"><?php echo $pendingItems; ?></div>
            <div class="stat-label">Pending Verifications</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-number"><?php echo $returnedItems; ?></div>
            <div class="stat-label">Items Returned</div>
        </div>
    </div>

    <div class="tabs-container">
        <div class="tabs">
            <div class="tab active" onclick="switchTab('reports')">📋 All Reports</div>
            <div class="tab" onclick="switchTab('users')">👥 User Management</div>
        </div>

        <!-- Reports Tab -->
        <div id="reports" class="tab-content active">
            <h2>All Reports</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Reported By</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($reports as $item): ?>
                        <tr>
                            <td><?php echo $item['id']; ?></td>
                            <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                            <td><?php echo htmlspecialchars($item['email']); ?></td>
                            <td><?php echo htmlspecialchars($item['category']); ?></td>
                            <td><?php echo htmlspecialchars($item['status']); ?></td>
                            <td><?php echo htmlspecialchars($item['date_reported']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Users Tab -->
        <div id="users" class="tab-content">
            <h2>Users</h2>
            <?php foreach($users as $user): ?>
                <div class="user-card">
                    <div class="user-info-inline">
                        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p style="color: #666;"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div>
                        <span class="role-badge role-<?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
function switchTab(tabName) {
    const tabs = document.querySelectorAll('.tab');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => tab.classList.remove('active'));
    contents.forEach(content => content.classList.remove('active'));

    event.target.classList.add('active');
    document.getElementById(tabName).classList.add('active');
}
</script>
</body>
</html>
