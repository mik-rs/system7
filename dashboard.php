<?php
require_once 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Blue Life Water Station</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-tint"></i>
            </div>
            <div class="logo-text">
                <span class="brand-name">BLUE LIFE</span>
                <span class="brand-subtitle">WATER STATION</span>
            </div>
        </div>

        <div class="user-profile">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <span class="user-role"><?php echo strtoupper($_SESSION['role']); ?></span>
        </div>

        <nav class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
            <a href="order.php" class="menu-item">
                <i class="fas fa-file-alt"></i>
                <span>Orders</span>
            </a>
            <a href="sales-report.php" class="menu-item">
                <i class="fas fa-chart-line"></i>
                <span>Sales Report</span>
            </a>
            <a href="stock.php" class="menu-item">
                <i class="fas fa-boxes"></i>
                <span>Stock</span>
            </a>
            <a href="reservations.php" class="menu-item">
                <i class="fas fa-bookmark"></i>
                <span>Reservations</span>
            </a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="staff_management.php" class="menu-item">
                <i class="fas fa-users-cog"></i>
                <span>Staff Management</span>
            </a>
            <a href="customer_account_management.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Customer Accounts</span>
            </a>
            <?php endif; ?>
            <a href="profile2.php" class="menu-item">
                <i class="fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
        </nav>

        <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <button class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="search-bar">
                    <input type="text" placeholder="search">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            <div class="header-right">
                <button class="notification-btn">
                    <i class="fas fa-bell"></i>
                </button>
                <div class="header-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h1>Dashboard Overview</h1>
                <p>Welcome back! Here's what's happening today.</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card green">
                    <div class="stat-content">
                        <h3>Today Sales</h3>
                        <div class="stat-value" id="todaySales">₱0.00</div>
                        <div class="stat-change positive" id="salesChange">
                            <i class="fas fa-arrow-up"></i> +0%
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>

                <div class="stat-card blue">
                    <div class="stat-content">
                        <h3>Pending Orders</h3>
                        <div class="stat-value" id="pendingOrders">0</div>
                        <div class="stat-info" id="pendingInfo">Loading...</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>

                <div class="stat-card purple">
                    <div class="stat-content">
                        <h3>Total Orders</h3>
                        <div class="stat-value" id="totalOrders">0</div>
                        <div class="stat-info">All time</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-content">
                        <h3>Active Customers</h3>
                        <div class="stat-value" id="activeCustomers">0</div>
                        <div class="stat-info">Unique customers</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="recent-orders">
                <h2>Recent Orders</h2>
                <div class="order-list" id="recentOrdersList">
                    <div class="loading-message">Loading recent orders...</div>
                </div>
            </div>
        </div>
    </main>

    <script src="js/staff_dashboard.js"></script>
</body>
</html>
