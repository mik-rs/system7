<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Account Management - Blue Life Water Station</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/customer_account_management.css">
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
            <span class="user-role">ADMIN</span>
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
            <a href="customer_account_management.php" class="menu-item active">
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
        <div class="container">
            <div class="page-header">
                <h1><i class="fas fa-users"></i> Customer Account Management</h1>
                <p>Manage customer accounts and profiles</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card total">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <div class="stat-label">Total Customers</div>
                        <div class="stat-value" id="totalCustomers">0</div>
                    </div>
                </div>
                <div class="stat-card active">
                    <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                    <div class="stat-info">
                        <div class="stat-label">Active Customers</div>
                        <div class="stat-value" id="activeCustomers">0</div>
                    </div>
                </div>
                <div class="stat-card complete">
                    <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                    <div class="stat-info">
                        <div class="stat-label">With Orders</div>
                        <div class="stat-value" id="customersWithOrders">0</div>
                    </div>
                </div>
                <div class="stat-card new">
                    <div class="stat-icon"><i class="fas fa-user-plus"></i></div>
                    <div class="stat-info">
                        <div class="stat-label">New This Month</div>
                        <div class="stat-value" id="newCustomers">0</div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter Section -->
            <div class="toolbar">
                <input type="text" id="searchInput" class="search-input" placeholder="Search by name, email, or phone...">
                <button class="btn btn-add" onclick="openAddModal()">
                    <i class="fas fa-plus"></i> Add New Customer
                </button>
                <button class="btn btn-search" onclick="searchCustomers()">
                    <i class="fas fa-search"></i> Search
                </button>
                <button class="btn btn-reset" onclick="resetFilters()">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>

            <!-- Customer Table -->
            <div class="table-container">
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Joined Date</th>
                            <th>Orders</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="customerTableBody">
                        <tr>
                            <td colspan="7" class="loading-cell">Loading customers...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Add/Edit Customer Modal -->
    <div id="customerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle"><i class="fas fa-user-plus"></i> Add New Customer</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form id="customerForm" onsubmit="return handleSubmit(event)">
                <input type="hidden" id="customerId">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> First Name</label>
                        <input type="text" id="firstName" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Last Name</label>
                        <input type="text" id="lastName" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Contact No.</label>
                        <input type="text" id="contact" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Password</label>
                        <input type="password" id="password">
                        <small id="passwordHint">Leave blank to keep current password</small>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Address</label>
                        <input type="text" id="address" required>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/customer_account_management.js"></script>
</body>
</html>
