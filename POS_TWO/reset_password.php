<?php

require_once 'config/db_connection.php';

$new_password = 'admin123'; 
$username = 'superadmin';

$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

try {

    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->fetch()) {
    
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt->execute([$hashed_password, $username]);
        echo "Password updated successfully for user: $username<br>";
        echo "New password: $new_password<br>";
    } else {
    
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'superadmin')");
        $stmt->execute([$username, $hashed_password]);
        echo "Superadmin account created successfully!<br>";
        echo "Username: $username<br>";
        echo "Password: $new_password<br>";
    }
    
    echo "<br><a href='login.php'>Go to Login</a>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

