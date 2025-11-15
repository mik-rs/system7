<?php
require_once 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings - Blue Life Water Station</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/profile2.css">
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
            <a href="profile2.php" class="menu-item active">
                <i class="fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <button class="settings-btn">
                <i class="fas fa-cog"></i> Settings
            </button>
            <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
        </div>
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

        <!-- Profile Settings Content -->
        <div class="dashboard-container">
            <div class="profile-header">
                <h1>Profile Settings</h1>
                <p>Manage your account information and settings</p>
            </div>

            <!-- Profile Card -->
            <div class="profile-card">
                <div class="profile-avatar-section">
                    <div class="large-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="profile-info">
                        <h2>Staff Member</h2>
                        <p>Samsung Staff</p>
                        <p class="contact-info">staff@bluelifewater.com • +63 912 345 6789</p>
                    </div>
                    <button class="edit-avatar-btn">
                        <i class="fas fa-camera"></i>
                    </button>
                </div>

                <!-- Tabbed Form -->
                <div class="profile-form">
                    <!-- Tab Headers -->
                    <div class="tab-headers">
                        <button class="tab-header active" onclick="switchTab('personal')">
                            Personal Info
                        </button>
                        <button class="tab-header" onclick="switchTab('security')">
                            Security
                        </button>
                    </div>

                    <!-- Personal Info Tab Content -->
                    <div id="personal-content" class="tab-content active">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" value="Staff Member" readonly>
                            </div>
                            <div class="form-group">
                                <label>Employee ID</label>
                                <input type="text" value="EMP-2024-001" readonly>
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" value="staff@gmail.com" readonly>
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" value="+63 912 345 6789" readonly>
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label>Address</label>
                            <input type="text" value="123 Main Street, Manila, Philippines" readonly>
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <select disabled>
                                <option>Station Staff</option>
                            </select>
                        </div>

                        <button class="save-changes-btn">Save Changes</button>
                    </div>

                    <!-- Security Tab Content -->
                    <div id="security-content" class="tab-content">
                        <h3 class="section-title">Change Password</h3>
                        
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" placeholder="">
                        </div>

                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" placeholder="">
                            <span class="input-hint">Must be at least 5 characters</span>
                        </div>

                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" placeholder="">
                        </div>

                        <button class="save-changes-btn">Update Password</button>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity-section">
                <h2>Recent Activity</h2>
                <div class="activity-list">
                    <div class="activity-item">
                        <span class="activity-text">Approved order ORD-002</span>
                        <span class="activity-time">2 hours ago</span>
                    </div>
                    <div class="activity-item">
                        <span class="activity-text">Updated sales report</span>
                        <span class="activity-time">5 hours ago</span>
                    </div>
                    <div class="activity-item">
                        <span class="activity-text">Rejected order ORD-054</span>
                        <span class="activity-time">1 day ago</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function switchTab(tabName) {
            // Get all tab headers and contents
            const tabHeaders = document.querySelectorAll('.tab-header');
            const tabContents = document.querySelectorAll('.tab-content');
            
            // Remove active class from all
            tabHeaders.forEach(header => header.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked tab
            event.target.classList.add('active');
            
            // Show corresponding content
            if (tabName === 'personal') {
                document.getElementById('personal-content').classList.add('active');
            } else if (tabName === 'security') {
                document.getElementById('security-content').classList.add('active');
            }
        }
    </script>
</body>
</html>
