<?php

$mysqli = new mysqli("localhost", "root", "", "db_ci4");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$expected_tables = ['users', 'categories', 'products', 'orders', 'order_details', 'payments', 'carts', 'cart_items'];

echo "=== DATABASE VERIFICATION ===\n";

foreach ($expected_tables as $table) {
    $result = $mysqli->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "[OK] Table '$table' exists.\n";
        
        // Check for specific columns based on requirements
        if ($table == 'users') {
            $col_res = $mysqli->query("SHOW COLUMNS FROM users LIKE 'full_name'");
            if ($col_res->num_rows > 0) echo "  -> [OK] Column 'full_name' exists in users.\n";
            else echo "  -> [ERROR] Column 'full_name' missing in users.\n";
        }
    } else {
        echo "[ERROR] Table '$table' DOES NOT exist!\n";
    }
}

echo "=== VERIFICATION COMPLETE ===\n";
$mysqli->close();
?>
