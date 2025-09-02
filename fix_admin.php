<?php
// Script to fix admin password
require_once 'config.php';

try {
    echo "<h2>Memperbaiki Password Admin</h2>";
    
    // Check if admin exists
    $stmt = $pdo->query("SELECT id, username, password FROM admins WHERE username = 'admin'");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<h3>Admin ditemukan:</h3>";
        echo "<p>ID: " . $admin['id'] . "</p>";
        echo "<p>Username: " . $admin['username'] . "</p>";
        echo "<p>Password hash: " . $admin['password'] . "</p>";
        
        // Update password to ensure it's correct
        $new_password = 'admin123';
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
        $stmt->execute([$hashed_password, 'admin']);
        
        echo "<p><strong>Password telah diperbarui!</strong></p>";
        echo "<p>Password baru: " . $new_password . "</p>";
        echo "<p>Password hash baru: " . $hashed_password . "</p>";
    } else {
        // Create admin user if not exists
        $new_password = 'admin123';
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute(['admin', $hashed_password]);
        
        echo "<h3>Admin baru telah dibuat:</h3>";
        echo "<p>Username: admin</p>";
        echo "<p>Password: " . $new_password . "</p>";
        echo "<p>Password hash: " . $hashed_password . "</p>";
    }
    
    echo "<p><a href='admin_login.php' class='btn btn-primary'>Coba login admin sekarang</a></p>";
    echo "<p><a href='index.php'>Kembali ke halaman utama</a></p>";
} catch (PDOException $e) {
    echo "<h2>Error:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Pastikan database 'ppdb_db' sudah dibuat dan file 'database.sql' sudah diimport.</p>";
}
?>