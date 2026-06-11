<?php
$host = 'sinkarkeskemkes-go.my.id';
$db   = 'sinkarke_kes';
$user = 'sinkarke_admin';
$pass = 'f*Yu{5ku[p)Io4ff';
$charset = 'utf8mb4';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    echo "✓ MySQL connection OK<br>";
    
    // Cek apakah database ada
    $databases = $pdo->query("SHOW DATABASES LIKE 'sinkarkes'")->fetchAll();
    if (count($databases) > 0) {
        echo "✓ Database 'sinkarkes' exists<br>";
    } else {
        echo "✗ Database 'sinkarkes' NOT FOUND<br>";
        echo "→ Please create database 'sinkarkes' in phpMyAdmin<br>";
    }
    
} catch (PDOException $e) {
    echo "✗ Connection failed: " . $e->getMessage();
}
?>