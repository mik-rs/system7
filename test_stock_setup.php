<?php
// Test file to check if stock tables are set up correctly
require_once 'db_connection.php';

echo "<h2>Stock System Setup Test</h2>";

// Check if stocks table exists
echo "<h3>1. Checking if 'stocks' table exists...</h3>";
$result = $conn->query("SHOW TABLES LIKE 'stocks'");
if ($result->num_rows > 0) {
    echo "✅ 'stocks' table EXISTS<br>";
    
    // Check stock data
    $result = $conn->query("SELECT * FROM stocks");
    echo "Found " . $result->num_rows . " stock items:<br>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Product Name</th><th>Unit Size</th><th>Current Stock</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['product_name'] . "</td>";
        echo "<td>" . $row['unit_size'] . "</td>";
        echo "<td>" . $row['current_stock'] . "</td>";
        echo "</tr>";
    }
    echo "</table><br>";
} else {
    echo "❌ 'stocks' table DOES NOT EXIST<br>";
    echo "Please run: sql/create_stocks_table.sql<br><br>";
}

// Check if product_stock_mapping table exists
echo "<h3>2. Checking if 'product_stock_mapping' table exists...</h3>";
$result = $conn->query("SHOW TABLES LIKE 'product_stock_mapping'");
if ($result->num_rows > 0) {
    echo "✅ 'product_stock_mapping' table EXISTS<br>";
    
    // Check mapping data
    $result = $conn->query("SELECT * FROM product_stock_mapping");
    echo "Found " . $result->num_rows . " mappings:<br>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Product Name</th><th>Stock ID</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['product_name'] . "</td>";
        echo "<td>" . $row['stock_id'] . "</td>";
        echo "</tr>";
    }
    echo "</table><br>";
} else {
    echo "❌ 'product_stock_mapping' table DOES NOT EXIST<br>";
    echo "Please run: sql/create_reservations_table.sql<br><br>";
}

// Check if reservations table exists
echo "<h3>3. Checking if 'reservations' table exists...</h3>";
$result = $conn->query("SHOW TABLES LIKE 'reservations'");
if ($result->num_rows > 0) {
    echo "✅ 'reservations' table EXISTS<br>";
    
    $result = $conn->query("SELECT COUNT(*) as count FROM reservations");
    $row = $result->fetch_assoc();
    echo "Found " . $row['count'] . " reservations<br><br>";
} else {
    echo "❌ 'reservations' table DOES NOT EXIST<br>";
    echo "Please run: sql/create_reservations_table.sql<br><br>";
}

// Test get_product_stock.php output
echo "<h3>4. Testing get_product_stock.php output...</h3>";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/system/get_product_stock.php");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$output = curl_exec($ch);
curl_close($ch);

echo "API Response:<br>";
echo "<pre>" . htmlspecialchars($output) . "</pre>";

$data = json_decode($output, true);
if ($data && isset($data['success']) && $data['success']) {
    echo "✅ API is working correctly<br>";
    echo "Products found: " . count($data['products']) . "<br>";
} else {
    echo "❌ API has issues<br>";
}

echo "<hr>";
echo "<h3>Summary:</h3>";
echo "If you see ❌ marks above, you need to:<br>";
echo "1. Run sql/create_stocks_table.sql in phpMyAdmin<br>";
echo "2. Run sql/create_reservations_table.sql in phpMyAdmin<br>";
echo "3. Refresh this page to verify<br>";
?>
