<?php

echo "<h1>POS System Setup Check</h1>";

require_once 'config/db_connection.php';

try {
    $stmt = $conn->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    echo "<p>Users table has " . $result['count'] . " records.</p>";
    
    $tables = ['users', 'products', 'orders', 'order_items'];
    foreach ($tables as $table) {
        $stmt = $conn->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✓ Table '$table' exists</p>";
        } else {
            echo "<p style='color: red;'>✗ Table '$table' is missing</p>";
        }
    }
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE role = 'superadmin' LIMIT 1");
    $stmt->execute();
    $superadmin = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($superadmin) {
        echo "<p style='color: green;'>✓ Superadmin account exists</p>";
        echo "<p>Username: " . htmlspecialchars($superadmin['username']) . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Superadmin account is missing. Please run database.sql</p>";
    }
    
    echo "<br><a href='login.php'>Go to Login</a> | <a href='index.html'>Go to Home</a>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in config/db_connection.php</p>";
}
?>

