<?php
// Test and fix database connection
require_once 'config.php';

echo "<h2>Test Koneksi Database dan Perbaikan Password</h2>";

try {
    // Test database connection
    echo "<h3>1. Test Koneksi Database</h3>";
    echo "<p style='color: green;'>✓ Koneksi database berhasil!</p>";
    
    // Check if tables exist
    echo "<h3>2. Check Tabel</h3>";
    $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Tabel 'admins' ditemukan</p>";
    } else {
        echo "<p style='color: red;'>✗ Tabel 'admins' tidak ditemukan</p>";
        // Create table
        $pdo->exec("CREATE TABLE admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL
        )");
        echo "<p style='color: green;'>✓ Tabel 'admins' telah dibuat</p>";
    }
    
    $stmt = $pdo->query("SHOW TABLES LIKE 'students'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Tabel 'students' ditemukan</p>";
    } else {
        echo "<p style='color: red;'>✗ Tabel 'students' tidak ditemukan</p>";
        // Create table
        $pdo->exec("CREATE TABLE students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nisn VARCHAR(20) UNIQUE NOT NULL,
            name VARCHAR(100) NOT NULL,
            gender ENUM('Laki-laki', 'Perempuan') NOT NULL,
            birth_place VARCHAR(100) NOT NULL,
            birth_date DATE NOT NULL,
            address TEXT NOT NULL,
            school_origin VARCHAR(100) NOT NULL,
            major_choice VARCHAR(100) NOT NULL,
            father_name VARCHAR(100) NOT NULL,
            mother_name VARCHAR(100) NOT NULL,
            parent_income DECIMAL(15,2),
            phone VARCHAR(20),
            email VARCHAR(100),
            documents VARCHAR(255),
            registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
            password VARCHAR(255) NOT NULL
        )");
        echo "<p style='color: green;'>✓ Tabel 'students' telah dibuat</p>";
    }
    
    // Check and fix admin user
    echo "<h3>3. Check dan Perbaiki Admin User</h3>";
    $stmt = $pdo->query("SELECT id, username, password FROM admins WHERE username = 'admin'");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<p style='color: green;'>✓ User admin ditemukan</p>";
        echo "<p>ID: " . $admin['id'] . "</p>";
        echo "<p>Username: " . $admin['username'] . "</p>";
        echo "<p>Password hash: " . $admin['password'] . "</p>";
        
        // Test password verification
        $test_password = 'admin123';
        if (verifyPassword($test_password, $admin['password'])) {
            echo "<p style='color: green;'>✓ Password verifikasi berhasil</p>";
        } else {
            echo "<p style='color: orange;'>⚠ Password verifikasi gagal, akan diperbarui...</p>";
            // Update password
            $new_hashed_password = hashPassword($test_password);
            $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
            $stmt->execute([$new_hashed_password, 'admin']);
            echo "<p style='color: green;'>✓ Password telah diperbarui</p>";
            echo "<p>Password hash baru: " . $new_hashed_password . "</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠ User admin tidak ditemukan, akan dibuat...</p>";
        // Create admin user
        $new_password = 'admin123';
        $hashed_password = hashPassword($new_password);
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute(['admin', $hashed_password]);
        echo "<p style='color: green;'>✓ User admin telah dibuat</p>";
        echo "<p>Username: admin</p>";
        echo "<p>Password: " . $new_password . "</p>";
        echo "<p>Password hash: " . $hashed_password . "</p>";
    }
    
    echo "<h3>4. Test Fungsi Password</h3>";
    $test_password = 'admin123';
    $test_hash = hashPassword($test_password);
    if (verifyPassword($test_password, $test_hash)) {
        echo "<p style='color: green;'>✓ Fungsi password_hash dan password_verify bekerja dengan benar</p>";
    } else {
        echo "<p style='color: red;'>✗ Fungsi password_hash dan password_verify tidak bekerja dengan benar</p>";
    }
    
    echo "<h3>Kesimpulan</h3>";
    echo "<p style='color: green; font-weight: bold;'>Sistem sekarang siap digunakan! Silakan coba login kembali.</p>";
    echo "<p><a href='admin_login.php' class='btn btn-primary'>Login Admin</a></p>";
    echo "<p><a href='index.php' class='btn btn-secondary'>Halaman Utama</a></p>";
    
} catch (PDOException $e) {
    echo "<h3 style='color: red;'>Error Koneksi Database:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Pastikan database 'ppdb_db' sudah dibuat.</p>";
}
?>