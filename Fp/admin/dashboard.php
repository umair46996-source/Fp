<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.html");
    exit;
}
include '../Backend/db.php';

// Get stats
$productCount = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
$orderCount = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0];
$userCount = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0] ?? 0;
$pendingOrders = $conn->query("SELECT COUNT(*) FROM orders WHERE status='processing'")->fetch_row()[0];
$deliveredOrders = $conn->query("SELECT COUNT(*) FROM orders WHERE status='delivered' OR status='approved'")->fetch_row()[0];
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - FreshMart</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        <div class="dashboard-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="panel.php">Add Product</a>
            <a href="orders.php">Orders Table</a>
        </div>
        <h2>Overview & Stats</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <h2><?= $orderCount ?></h2>
                <p>Total Orders</p>
            </div>
            <div class="stat-card">
                <h2><?= $pendingOrders ?></h2>
                <p>Pending Orders</p>
            </div>
            <div class="stat-card">
                <h2><?= $deliveredOrders ?></h2>
                <p>Delivered Orders</p>
            </div>
            <div class="stat-card">
                <h2><?= $productCount ?></h2>
                <p>Total Products</p>
            </div>
            <div class="stat-card">
                <h2><?= $userCount ?></h2>
                <p>Total Users</p>
            </div>
        </div>
        <!-- Add more dashboard widgets or charts here -->
    </div>
</body>
</html>
