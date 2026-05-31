<?php
// check-admin.php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h1>Admin User Check</h1>";

$query = "SELECT id, username, email, password FROM admin_users";
$stmt = $db->prepare($query);
$stmt->execute();

if($stmt->rowCount() > 0) {
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Password (stored)</th></tr>";
    foreach($users as $user) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['password'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red'>No admin users found!</p>";
}

echo "<h2>Create New Admin User</h2>";
echo "<form method='POST'>";
echo "Username: <input type='text' name='username' value='admin' required><br><br>";
echo "Email: <input type='email' name='email' value='admin@test.com' required><br><br>";
echo "Password: <input type='password' name='password' value='admin123' required><br><br>";
echo "<button type='submit' name='create'>Create Admin User</button>";
echo "</form>";

if(isset($_POST['create'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $plain_password = $_POST['password'];
    
    // Store as plain text for now (temporary)
    $insert = "INSERT INTO admin_users (username, email, password, full_name, role, status) 
               VALUES (:username, :email, :password, 'Administrator', 'admin', 'active')";
    $stmt = $db->prepare($insert);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $plain_password);
    
    if($stmt->execute()) {
        echo "<p style='color:green'>Admin user created! Password stored as: " . $plain_password . "</p>";
        echo "<p>Now try logging in with:<br>Username: $username<br>Password: $plain_password</p>";
    } else {
        echo "<p style='color:red'>Error creating user</p>";
    }
}
?>