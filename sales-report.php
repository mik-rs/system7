<?php
require_once 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report - Blue Life Water Station</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/sales.css">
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
            <a href="dashboard.php" class="menu-item">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
            <a href="order.php" class="menu-item">
                <i class="fas fa-file-alt"></i>
                <span>Orders</span>
            </a>
            <a href="sales-report.php" class="menu-item active">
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

        <!-- Sales Report Content -->
        <div class="dashboard-container">
            <div class="sales-header">
                <div class="sales-title">
                    <h1>Sales Report</h1>
                    <p>Track and manage your daily sales performance</p>
                </div>
                <div class="sales-actions">
                    <button class="export-btn-outline">
                        <i class="fas fa-download"></i> Export
                    </button>
                    <button class="add-sales-btn">
                        <i class="fas fa-plus"></i> Add Sales
                    </button>
                </div>
            </div>

            <!-- Sales Stats Cards -->
            <div class="sales-stats-grid">
                <div class="sales-stat-card green">
                    <div class="stat-info">
                        <h3>Total Revenue</h3>
                        <div class="stat-number">₱10,620</div>
                        <div class="stat-subtext">+8.2% vs last month</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>

                <div class="sales-stat-card blue">
                    <div class="stat-info">
                        <h3>Gallons Sold</h3>
                        <div class="stat-number">257</div>
                        <div class="stat-subtext">+6 sales</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>

                <div class="sales-stat-card purple">
                    <div class="stat-info">
                        <h3>Transactions</h3>
                        <div class="stat-number">143</div>
                        <div class="stat-subtext">+12.5% vs last month</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>

                <div class="sales-stat-card orange">
                    <div class="stat-info">
                        <h3>Avg per Day</h3>
                        <div class="stat-number">₱7,000</div>
                        <div class="stat-subtext">+0.25%</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>

            <!-- Sales History Table -->
            <div class="sales-history-container">
                <h2>Sales History</h2>
                <table class="sales-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Gallons Sold</th>
                            <th>Revenue</th>
                            <th>Transactions</th>
                            <th>Avg/Transaction</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="date-cell">Nov 8, 2025</td>
                            <td class="gallons-cell">145 gallons</td>
                            <td class="revenue-cell">₱7,250</td>
                            <td class="transactions-cell">23</td>
                            <td class="avg-cell">₱315.22</td>
                        </tr>
                        <tr>
                            <td class="date-cell">Nov 7, 2025</td>
                            <td class="gallons-cell">112 gallons</td>
                            <td class="revenue-cell">₱5,600</td>
                            <td class="transactions-cell">18</td>
                            <td class="avg-cell">₱311.11</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
