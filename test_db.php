<?php
// Test database connection
require_once 'config.php';

try {
    // Test query
    $stmt = $pdo->query("SELECT COUNT(*) FROM students");
    $count = $stmt->fetchColumn();
    
    echo "<h2>Koneksi Database Berhasil!</h2>";
    echo "<p>Jumlah data siswa: " . $count . "</p>";
    
    // Test admin table
    $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
    $count = $stmt->fetchColumn();
    echo "<p>Jumlah data admin: " . $count . "</p>";
    
    echo "<p><a href='index.php'>Kembali ke halaman utama</a></p>";
} catch (PDOException $e) {
    echo "<h2>Error Koneksi Database:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Pastikan database 'ppdb_db' sudah dibuat dan file 'database.sql' sudah diimport.</p>";
}
?>