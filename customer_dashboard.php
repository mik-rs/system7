<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Check if user is a customer (not staff/admin)
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'customer') {
    header("location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Bluelife</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/customer_dashboard.css" />
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="nav-left">
                    <a href="home.php">Home</a>
                    <a href="aboutus.php">About us</a>
                </div>
                <div class="nav-separator"></div>
                <a href="home.php" class="nav-logo">
                    <img src="picture/Screenshot_2025-11-02_165052s-removebg-preview.png" alt="Bluelife Logo" />
                </a>
                <div class="nav-separator"></div>
                <div class="nav-right">
                    <a href="products.php">Products</a>
                    <div class="cart-icon-wrapper">
                        <svg class="cart-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 2C9 1.44772 9.44772 1 10 1H14C14.5523 1 15 1.44772 15 2V4H20C20.5523 4 21 4.44772 21 5C21 5.55228 20.5523 6 20 6H19.9311L18.6248 19.1679C18.498 20.7684 17.1559 22 15.5501 22H8.44992C6.84414 22 5.50197 20.7684 5.37524 19.1679L4.06886 6H4C3.44772 6 3 5.55228 3 5C3 4.44772 3.44772 4 4 4H9V2ZM11 4H13V3H11V4ZM6.07398 6L7.36583 18.8906C7.42177 19.5113 7.9301 20 8.44992 20H15.5501C16.0699 20 16.5782 19.5113 16.6342 18.8906L17.926 6H6.07398Z" fill="#27b1ff"/>
                        </svg>
                        <span class="cart-badge" style="display: none;">0</span>
                    </div>
                    <a class="active" href="customer_dashboard.php">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="8" r="4" stroke="#27b1ff" stroke-width="2"/>
                            <path d="M4 20C4 16.6863 6.68629 14 10 14H14C17.3137 14 20 16.6863 20 20" stroke="#27b1ff" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </a>
                    <a href="logout.php" style="color: #ff4d4d;">Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="dashboard-wrapper">
        <div class="container">
            <div class="dashboard-container">
                <!-- Sidebar -->
                <aside class="dashboard-sidebar">
                    <div class="user-info">
                        <div class="user-avatar">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="4" fill="#27b1ff"/>
                                <path d="M4 20C4 16.6863 6.68629 14 10 14H14C17.3137 14 20 16.6863 20 20" fill="#27b1ff"/>
                            </svg>
                        </div>
                        <h3><?php echo htmlspecialchars($_SESSION['email']); ?></h3>
                        <p class="user-role">Customer</p>
                    </div>

                    <nav class="sidebar-menu">
                        <a href="#profile" class="menu-item active" data-section="profile">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/>
                                <path d="M4 20C4 16.6863 6.68629 14 10 14H14C17.3137 14 20 16.6863 20 20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            <span>Profile</span>
                        </a>
                        <a href="#orders" class="menu-item" data-section="orders">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 3H5L5.4 5M7 13H17L21 5H5.4M7 13L5.4 5M7 13L4.70711 15.2929C4.07714 15.9229 4.52331 17 5.41421 17H17M17 17C15.8954 17 15 17.8954 15 19C15 20.1046 15.8954 21 17 21C18.1046 21 19 20.1046 19 19C19 17.8954 18.1046 17 17 17ZM9 19C9 20.1046 8.10457 21 7 21C5.89543 21 5 20.1046 5 19C5 17.8954 5.89543 17 7 17C8.10457 17 9 17.8954 9 19Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>My Orders</span>
                        </a>
                    </nav>
                </aside>

                <!-- Main Content -->
                <main class="dashboard-main">
                    <!-- Profile Section -->
                    <section id="profile-section" class="content-section active">
                        <div class="section-header">
                            <h2>My Profile</h2>
                            <p>Manage your account information</p>
                        </div>

                        <div class="profile-card">
                            <form id="profileForm">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>User ID</label>
                                        <input type="text" value="<?php echo htmlspecialchars($_SESSION['id'] ?? 'N/A'); ?>" readonly>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" id="firstName" placeholder="Enter first name">
                                    </div>
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input type="text" id="lastName" placeholder="Enter last name">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="tel" id="phone" placeholder="Enter phone number">
                                </div>

                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea id="address" rows="3" placeholder="Enter your delivery address"></textarea>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-save">Save Changes</button>
                                    <button type="button" class="btn-cancel">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </section>

                    <!-- Orders Section -->
                    <section id="orders-section" class="content-section">
                        <div class="section-header">
                            <h2>My Orders</h2>
                            <p>Track and manage your orders</p>
                        </div>

                        <!-- Order Tabs -->
                        <div class="order-tabs">
                            <button class="order-tab active" data-status="order">Order</button>
                            <button class="order-tab" data-status="shipped">Ship</button>
                            <button class="order-tab" data-status="reservations">
                                Reservations
                                <span class="reservation-badge" style="display: none;">0</span>
                            </button>
                            <button class="order-tab" data-status="complete">Complete</button>
                            <button class="order-tab" data-status="cancelled">Cancelled</button>
                            <button class="order-tab" data-status="rejected">Rejected</button>
                        </div>

                        <!-- Orders Container -->
                        <div class="orders-container" id="ordersContainer">
                            <div class="loading">Loading orders...</div>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container footer-row">
            <div class="footer-left">
                <img src="picture/Screenshot_2025-11-02_165052s-removebg-preview.png" alt="Bluelife Logo" class="footer-logo" />
                <span class="brand-text">@ 2024 Bluelife Co. All Rights Reserved</span>
            </div>
            <div class="footer-right">
                <span class="label">Our Socials:</span>
                <div class="socials">
                    <a class="fb" href="https://facebook.com" target="_blank" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path fill="#1877F2" d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a class="mail" href="mailto:info@bluelife.com" aria-label="Email">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path fill="#EA4335" d="M24 5.457v13.909c0 .904-.732 1.636-1.636 1.636h-3.819V11.73L12 16.64l-6.545-4.91v9.273H1.636A1.636 1.636 0 0 1 0 19.366V5.457c0-2.023 2.309-3.178 3.927-1.964L5.455 4.64 12 9.548l6.545-4.91 1.528-1.145C21.69 2.28 24 3.434 24 5.457z"/>
                        </svg>
                    </a>
                    <a class="ig" href="https://instagram.com" target="_blank" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="ig-gradient" x1="0%" y1="100%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#FFD521;stop-opacity:1" />
                                    <stop offset="5%" style="stop-color:#FFD521;stop-opacity:1" />
                                    <stop offset="50%" style="stop-color:#F50000;stop-opacity:1" />
                                    <stop offset="95%" style="stop-color:#B900B4;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#B900B4;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path fill="url(#ig-gradient)" d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/cart.js"></script>
    <script src="js/customer_dashboard.js"></script>
</body>
</html>
