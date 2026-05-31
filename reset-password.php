<?php
// reset-password.php - Run this once to reset admin password
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Method 1: Using MD5 (simple but works)
$username = 'admin';
$new_password = 'admin123';  // Simple password

// Try to update with MD5
$query = "UPDATE admin_users SET password = MD5(:password) WHERE username = :username";
$stmt = $db->prepare($query);
$stmt->bindParam(':password', $new_password);
$stmt->bindParam(':username', $username);

if($stmt->execute()) {
    echo "✅ Password reset successful!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "<a href='admin/login.php'>Click here to login</a>";
} else {
    echo "❌ Update failed. Checking if admin user exists...<br>";
    
    // Check if admin exists
    $checkQuery = "SELECT * FROM admin_users WHERE username = :username";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(':username', $username);
    $checkStmt->execute();
    
    if($checkStmt->rowCount() == 0) {
        echo "Admin user not found. Creating new admin...<br>";
        
        $insertQuery = "INSERT INTO admin_users (username, email, password, full_name, role, status) 
                        VALUES (:username, :email, MD5(:password), :full_name, 'admin', 'active')";
        $insertStmt = $db->prepare($insertQuery);
        $insertStmt->bindParam(':username', $username);
        $insertStmt->bindParam(':email', $username . '@test.com');
        $insertStmt->bindParam(':password', $new_password);
        $insertStmt->bindParam(':full_name', 'Administrator');
        
        if($insertStmt->execute()) {
            echo "✅ Admin user created!<br>";
            echo "Username: admin<br>";
            echo "Password: admin123<br>";
        }
    }
}
?>