<?php
session_start();

echo "<h2>Session Debug Information</h2>";
echo "<pre>";
echo "Session Variables:\n";
print_r($_SESSION);
echo "\n\nCart Contents:\n";
print_r($_SESSION['cart'] ?? 'Cart is empty');
echo "</pre>";

if (isset($_SESSION['id'])) {
    echo "<p style='color: green;'>✓ User ID is set: " . $_SESSION['id'] . "</p>";
} else {
    echo "<p style='color: red;'>✗ User ID is NOT set</p>";
}

if (isset($_SESSION['email'])) {
    echo "<p style='color: green;'>✓ Email is set: " . $_SESSION['email'] . "</p>";
} else {
    echo "<p style='color: red;'>✗ Email is NOT set</p>";
}

if (isset($_SESSION['loggedin'])) {
    echo "<p style='color: green;'>✓ Login status: " . ($_SESSION['loggedin'] ? 'Logged In' : 'Not Logged In') . "</p>";
} else {
    echo "<p style='color: red;'>✗ Login status is NOT set</p>";
}
?>

<hr>
<a href="home.php">Go to Home</a> | 
<a href="products.php">Go to Products</a> | 
<a href="customer_dashboard.php">Go to Dashboard</a>
