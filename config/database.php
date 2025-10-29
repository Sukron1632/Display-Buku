<?php
// Konfigurasi koneksi database menggunakan PDO
$host = 'localhost';
$dbname = 'db_buku_sederhana';
$username = 'root';
$password = '';

try {
    // Membuat instance PDO untuk koneksi ke MySQL
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Mengaktifkan mode error agar melempar exception saat terjadi error SQL
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>