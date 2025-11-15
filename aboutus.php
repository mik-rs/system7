<?php 
session_start();
$is_logged_in = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Blue Life Water Refilling Station</title>
    <link rel="stylesheet" href="css/aboutus.css">
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="nav-left">
                    <a href="home.php">Home</a>
                    <a class="active" href="aboutus.php">About us</a>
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
                    <?php if($is_logged_in): ?>
                        <a href="customer_dashboard.php" title="My Account">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="4" stroke="#27b1ff" stroke-width="2"/>
                                <path d="M4 20C4 16.6863 6.68629 14 10 14H14C17.3137 14 20 16.6863 20 20" stroke="#27b1ff" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </a>
                        <a href="logout.php" style="color: #ff4d4d;">Logout</a>
                    <?php else: ?>
                        <a href="login.php">Login</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1 class="hero-title">Pure Water,<br><span class="highlight">Trusted Solution</span></h1>
            <p class="hero-subtitle">Delivering premium quality drinking water since **** committed to<br>health, sustainability, and community wellness.</p>
            <a href="#contact" class="btn-primary">Get Started →</a>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="our-story">
        <div class="container">
            <div class="story-content">
                <h2>Our Story</h2>
                <p>What started as a small family venture has grown into a trusted water-refilling station serving thousands of families daily. We believe that access to clean, affordable drinking water is a fundamental right, not a luxury.</p>
                <p>Our journey began with a simple mission: to provide communities with safe, purified water through state-of-the-art filtration systems. We use an 8-stage purification process, utilizing the latest UV filtration technology and rigorous quality testing to ensure every drop meets the highest international standards.</p>
                <p>Today, we're not just a water station—we're part of your daily routine, reducing plastic waste while ensuring that pure water remains accessible to all. Our story continues to unfold with every satisfied customer.</p>
            </div>
            <div class="story-image">
                <div class="image-placeholder"></div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="core-values">
        <div class="container">
            <div class="section-header">
                <span class="badge">Core Values</span>
                <h2>What We Stand For</h2>
                <p>Our values guide every decision we make and shape the way we serve our community.</p>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="icon">📋</div>
                    <h3>Quality Assurance</h3>
                    <p>Every batch is tested and verified to ensure you receive only the purest water.</p>
                </div>
                <div class="value-card">
                    <div class="icon">❤️</div>
                    <h3>Customer Care</h3>
                    <p>Your health and satisfaction are our top priority. We're here to serve you better.</p>
                </div>
                <div class="value-card">
                    <div class="icon">♻️</div>
                    <h3>Sustainability</h3>
                    <p>Reducing single-use plastic, one refill at a time. Together, we make a difference.</p>
                </div>
                <div class="value-card">
                    <div class="icon">⭐</div>
                    <h3>Excellence</h3>
                    <p>Committed to consistent excellence and ongoing improvements to serve you better.</p>
                </div>
                <div class="value-card">
                    <div class="icon">🤝</div>
                    <h3>Community</h3>
                    <p>Building strong partnerships and giving back to the communities we serve.</p>
                </div>
                <div class="value-card">
                    <div class="icon">💡</div>
                    <h3>Innovation</h3>
                    <p>Embracing new technology and methods to deliver the best water experience.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Trusted Partner Section -->
    <section class="trusted-partner">
        <div class="container">
            <div class="partner-content">
                <span class="badge">Why Choose Us</span>
                <h2>Your Trusted Partner for Pure Water</h2>
                <p>We have made it our business to put people first and provide the best service to deliver clean, safe, and affordable drinking water through advanced purification.</p>
                
                <div class="features-grid">
                    <div class="feature">
                        <div class="feature-icon">💧</div>
                        <div class="feature-text">
                            <h4>7-Stage Purification</h4>
                            <p>Our advanced filtration system removes impurities effectively.</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">🕐</div>
                        <div class="feature-text">
                            <h4>24/7 Service</h4>
                            <p>Around-the-clock availability for your convenience.</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">💰</div>
                        <div class="feature-text">
                            <h4>Affordable Pricing</h4>
                            <p>Quality water without breaking the bank.</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">✅</div>
                        <div class="feature-text">
                            <h4>Certified Quality</h4>
                            <p>Regular testing and health certified standards.</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">🌱</div>
                        <div class="feature-text">
                            <h4>Eco-Friendly</h4>
                            <p>Supporting a sustainable and greener future.</p>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">🔒</div>
                        <div class="feature-text">
                            <h4>Trusted Service</h4>
                            <p>Thousands of satisfied customers trust us.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="partner-image">
                <div class="image-placeholder"></div>
            </div>
        </div>
    </section>

    <!-- Impact Numbers Section -->
    <section class="impact">
        <div class="container">
            <h2>Our Impact in Numbers</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <h3>50+</h3>
                    <p>Happy Customers</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💧</div>
                    <h3>500+</h3>
                    <p>Gallons Dispensed</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🎯</div>
                    <h3>99.9%</h3>
                    <p>Purity Rate</p>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📈</div>
                    <h3>8+</h3>
                    <p>Years of Excellence</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <h2>Get in Touch</h2>
            <div class="contact-wrapper">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div>
                            <h4>Visit Us</h4>
                            <p>123 Main St, City Center</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div>
                            <h4>Call Us</h4>
                            <p>+63 2 345 789</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">✉️</div>
                        <div>
                            <h4>Email Us</h4>
                            <p>info@bluelife@gmail.com</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form>
                        <input type="text" placeholder="Your Name" required>
                        <input type="email" placeholder="Your Email" required>
                        <textarea placeholder="Your Message" rows="5" required></textarea>
                        <button type="submit" class="btn-submit">SUBMIT</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <img src="image/logo.png" alt="Blue Life Logo">
                    <p>© 2025 Blue Life Water Refilling Station. All rights reserve.</p>
                </div>
                <div class="footer-links">
                    <a href="index.php">Home</a>
                    <a href="#">Product</a>
                    <a href="#">Login</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/aboutus.js"></script>
    <script src="js/cart.js"></script>
</body>
</html>
