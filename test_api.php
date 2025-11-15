<!DOCTYPE html>
<html>
<head>
    <title>API Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .test-box { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        pre { background: #f0f0f0; padding: 15px; border-radius: 5px; overflow-x: auto; }
        button { background: #27b1ff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #1a9de6; }
    </style>
</head>
<body>
    <h1>🔍 Stock API Test Page</h1>
    
    <div class="test-box">
        <h2>Test 1: Direct PHP Include</h2>
        <div id="test1">
            <?php
            require_once 'db_connection.php';
            
            echo "<p><strong>Database Connection:</strong> ";
            if ($conn) {
                echo "<span class='success'>✅ Connected</span></p>";
                echo "<p>Database: " . $conn->host_info . "</p>";
                
                // Check if tables exist
                echo "<h3>Table Check:</h3>";
                
                $tables = ['stocks', 'product_stock_mapping', 'reservations'];
                foreach ($tables as $table) {
                    $result = $conn->query("SHOW TABLES LIKE '$table'");
                    if ($result && $result->num_rows > 0) {
                        echo "<p>✅ Table '$table' EXISTS</p>";
                        
                        if ($table === 'stocks') {
                            $data = $conn->query("SELECT COUNT(*) as count FROM $table");
                            $row = $data->fetch_assoc();
                            echo "<p style='margin-left: 20px;'>→ Has {$row['count']} records</p>";
                        }
                        
                        if ($table === 'product_stock_mapping') {
                            $data = $conn->query("SELECT * FROM $table");
                            echo "<p style='margin-left: 20px;'>→ Mappings:</p>";
                            echo "<ul style='margin-left: 40px;'>";
                            while ($row = $data->fetch_assoc()) {
                                echo "<li>{$row['product_name']} → Stock ID {$row['stock_id']}</li>";
                            }
                            echo "</ul>";
                        }
                    } else {
                        echo "<p class='error'>❌ Table '$table' MISSING</p>";
                    }
                }
            } else {
                echo "<span class='error'>❌ Failed</span></p>";
            }
            ?>
        </div>
    </div>
    
    <div class="test-box">
        <h2>Test 2: Fetch API Call</h2>
        <button onclick="testAPI()">Run API Test</button>
        <div id="test2" style="margin-top: 15px;"></div>
    </div>
    
    <div class="test-box">
        <h2>Test 3: Product Names on Page</h2>
        <div id="test3">
            <p>Go to <a href="products.php" target="_blank">products.php</a> and check browser console (F12)</p>
            <p>You should see logs like:</p>
            <pre>Loading product stocks...
Response status: 200
Stock data received: {...}
Product cards found: 4
Processing product: SLIM BOTTLE</pre>
        </div>
    </div>

    <script>
        async function testAPI() {
            const output = document.getElementById('test2');
            output.innerHTML = '<p>Testing...</p>';
            
            try {
                const response = await fetch('get_product_stock.php');
                const data = await response.json();
                
                let html = '<h3>Response:</h3>';
                html += '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
                
                if (data.success) {
                    html += '<p class="success">✅ API Working!</p>';
                    html += '<p>Products found: ' + data.products.length + '</p>';
                    
                    if (data.products.length > 0) {
                        html += '<h4>Stock Details:</h4><ul>';
                        data.products.forEach(p => {
                            html += '<li><strong>' + p.product_name + '</strong>: ';
                            html += p.current_stock + ' units ';
                            html += '(' + (p.in_stock ? 'In Stock' : 'Sold Out') + ')';
                            html += '</li>';
                        });
                        html += '</ul>';
                    }
                } else {
                    html += '<p class="error">❌ API Error: ' + data.message + '</p>';
                }
                
                output.innerHTML = html;
                
            } catch (error) {
                output.innerHTML = '<p class="error">❌ Fetch Error: ' + error.message + '</p>';
                console.error('Error:', error);
            }
        }
    </script>
</body>
</html>
