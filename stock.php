<?php
require_once 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Management - Blue Life Water Station</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/stock.css">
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
            <a href="sales-report.php" class="menu-item">
                <i class="fas fa-chart-line"></i>
                <span>Sales Report</span>
            </a>
            <a href="stock.php" class="menu-item active">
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

        <!-- Stock Management Content -->
        <div class="stock-container">
            <div class="stock-header">
                <h1>Product Stock Management</h1>
                <p>Monitor inventory, track stock levels, and manage restocking</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card green">
                    <div class="stat-content">
                        <h3>Total Items</h3>
                        <div class="stat-value" id="totalItems">0</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-cubes"></i>
                    </div>
                </div>

                <div class="stat-card blue">
                    <div class="stat-content">
                        <h3>Total Orders</h3>
                        <div class="stat-value" id="totalStockOrders">0</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                </div>

                <div class="stat-card red">
                    <div class="stat-content">
                        <h3>Low Stock Alert</h3>
                        <div class="stat-value" id="lowStockAlert">0</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>

                <div class="stat-card orange">
                    <div class="stat-content">
                        <h3>New Stock</h3>
                        <div class="stat-value" id="newStock">0</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-label">
                    <i class="fas fa-filter"></i>
                    <span>Filter Orders:</span>
                </div>
                <select class="filter-select" id="filterSelect">
                    <option value="all">All Items</option>
                    <option value="low">Low Stock</option>
                    <option value="new">New Stock</option>
                </select>
            </div>

            <!-- Stock Table -->
            <div class="stock-table-container">
                <table class="stock-table">
                    <thead>
                        <tr>
                            <th>Items</th>
                            <th>Units</th>
                            <th>Stock</th>
                            <th>Added Stock</th>
                            <th>Last Restocked</th>
                            <th>Orders</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="stockTableBody">
                        <tr>
                            <td colspan="7" class="loading-message">Loading stocks...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Add Stock Modal -->
    <div id="addStockModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Stock</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Product: <strong id="modalProductName"></strong></p>
                <div class="form-group">
                    <label>Quantity to Add:</label>
                    <input type="number" id="addQuantity" min="1" value="1" class="modal-input">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel-modal">Cancel</button>
                <button class="btn-confirm-add">Add Stock</button>
            </div>
        </div>
    </div>

    <!-- Remove Stock Modal -->
    <div id="removeStockModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Remove Stock</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Product: <strong id="modalRemoveProductName"></strong></p>
                <p>Current Stock: <strong id="modalCurrentStock"></strong></p>
                <div class="form-group">
                    <label>Quantity to Remove:</label>
                    <input type="number" id="removeQuantity" min="1" value="1" class="modal-input">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel-modal">Cancel</button>
                <button class="btn-confirm-remove">Remove Stock</button>
            </div>
        </div>
    </div>

    <script src="js/stock.js"></script>
</body>
</html>
