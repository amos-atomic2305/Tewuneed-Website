<?php
/**
 * Admin Setup Script
 * Creates admin_users table and default admin if not exists
 * TeWuNeed E-Commerce
 */

require_once '../config/database.php';

echo "<h2>TeWuNeed Admin Setup</h2>";

try {
    $db = getDB();
    
    // Check if admin_users table exists
    $tableExists = $db->query("SHOW TABLES LIKE 'admin_users'")->rowCount() > 0;
    
    if (!$tableExists) {
        echo "<p>Creating admin_users table...</p>";
        
        $db->exec("
            CREATE TABLE `admin_users` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `username` varchar(50) NOT NULL,
              `email` varchar(100) NOT NULL,
              `password` varchar(255) NOT NULL,
              `name` varchar(100) NOT NULL,
              `role` enum('super_admin','admin','staff') DEFAULT 'admin',
              `avatar` varchar(255) DEFAULT NULL,
              `status` enum('active','inactive') DEFAULT 'active',
              `last_login` datetime DEFAULT NULL,
              `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `username` (`username`),
              UNIQUE KEY `email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        
        echo "<p style='color: green;'>✅ admin_users table created!</p>";
    } else {
        echo "<p>✅ admin_users table already exists.</p>";
    }
    
    // Check if any admin exists
    $stmt = $db->query("SELECT COUNT(*) as count FROM admin_users");
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        echo "<p>Creating default admin user...</p>";
        
        // Create default admin with password: password123
        $password = password_hash('password123', PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("
            INSERT INTO admin_users (username, email, password, name, role, status) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute(['admin', 'admin@tewuneed.com', $password, 'Administrator', 'super_admin', 'active']);
        
        echo "<p style='color: green;'>✅ Default admin user created!</p>";
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
        echo "<h4>Admin Login Credentials:</h4>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Email:</strong> admin@tewuneed.com</p>";
        echo "<p><strong>Password:</strong> password123</p>";
        echo "</div>";
    } else {
        echo "<p>✅ Admin users already exist ({$result['count']} found).</p>";
        
        // Show existing admins
        $admins = $db->query("SELECT id, username, email, name, role, status FROM admin_users")->fetchAll();
        echo "<h4>Existing Admin Users:</h4>";
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Name</th><th>Role</th><th>Status</th></tr>";
        foreach ($admins as $admin) {
            echo "<tr>";
            echo "<td>{$admin['id']}</td>";
            echo "<td>{$admin['username']}</td>";
            echo "<td>{$admin['email']}</td>";
            echo "<td>{$admin['name']}</td>";
            echo "<td>{$admin['role']}</td>";
            echo "<td>{$admin['status']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<br><hr><br>";
    echo "<h3>Reset Admin Password</h3>";
    
    if (isset($_POST['reset_password'])) {
        $username = $_POST['username'] ?? 'admin';
        $newPassword = password_hash('password123', PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("UPDATE admin_users SET password = ? WHERE username = ?");
        $stmt->execute([$newPassword, $username]);
        
        echo "<p style='color: green;'>✅ Password reset to: password123</p>";
    }
    
    echo "<form method='post'>";
    echo "<input type='hidden' name='reset_password' value='1'>";
    echo "<input type='hidden' name='username' value='admin'>";
    echo "<button type='submit' style='padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;'>Reset Admin Password to password123</button>";
    echo "</form>";
    
    echo "<br><br>";
    echo "<a href='login.php' style='padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>Go to Admin Login →</a>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
