<?php
// Test file to verify reservation system is working
require_once 'db_connection.php';

echo "<h2>🔧 Reservation System Database Check</h2>";

// Check userinfo table
echo "<h3>1. Checking 'userinfo' table...</h3>";
$result = $conn->query("SHOW TABLES LIKE 'userinfo'");
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ 'userinfo' table EXISTS</p>";
    
    // Check columns
    $result = $conn->query("DESCRIBE userinfo");
    echo "<p><strong>Columns in userinfo table:</strong></p>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Default</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['Field']}</td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Default']}</td>";
        echo "</tr>";
    }
    echo "</table><br>";
    
    // Check if we have customer data
    $result = $conn->query("SELECT COUNT(*) as count FROM userinfo WHERE role = 'customer'");
    $row = $result->fetch_assoc();
    echo "<p>Found <strong>{$row['count']}</strong> customers</p>";
    
    // Show sample customer
    $result = $conn->query("SELECT id, email, first_name, last_name, role FROM userinfo WHERE role = 'customer' LIMIT 1");
    if ($result->num_rows > 0) {
        echo "<p><strong>Sample customer:</strong></p>";
        $customer = $result->fetch_assoc();
        echo "<pre>";
        print_r($customer);
        echo "</pre>";
    }
} else {
    echo "<p style='color: red;'>❌ 'userinfo' table DOES NOT EXIST</p>";
}

// Check reservations table
echo "<h3>2. Checking 'reservations' table...</h3>";
$result = $conn->query("SHOW TABLES LIKE 'reservations'");
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ 'reservations' table EXISTS</p>";
    
    // Check if we have any reservations
    $result = $conn->query("SELECT COUNT(*) as count FROM reservations");
    $row = $result->fetch_assoc();
    echo "<p>Found <strong>{$row['count']}</strong> reservations</p>";
    
    if ($row['count'] > 0) {
        // Show sample reservation with joined data
        $result = $conn->query("
            SELECT 
                r.id,
                r.user_id,
                r.product_name,
                r.quantity,
                r.status,
                u.email,
                u.first_name,
                u.last_name
            FROM reservations r
            LEFT JOIN userinfo u ON r.user_id = u.id
            LIMIT 1
        ");
        
        if ($result->num_rows > 0) {
            echo "<p><strong>Sample reservation with customer data:</strong></p>";
            $reservation = $result->fetch_assoc();
            echo "<pre>";
            print_r($reservation);
            echo "</pre>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ 'reservations' table DOES NOT EXIST</p>";
    echo "<p>Please run: sql/create_reservations_table.sql</p>";
}

// Test the API
echo "<h3>3. Testing get_all_reservations.php API...</h3>";
echo "<p>Note: You need to be logged in as staff/admin to use this API</p>";
echo "<p><a href='get_all_reservations.php' target='_blank'>Click here to test API</a></p>";

echo "<hr>";
echo "<h3>Summary:</h3>";
echo "<p>If all checks pass above, the reservation system should work!</p>";
echo "<p>If you see errors, run: <strong>sql/verify_user_tables.sql</strong></p>";
?>
