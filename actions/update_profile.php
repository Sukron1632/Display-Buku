<?php
// Aksi admin memperbarui profil user dari panel admin
session_start(); // Mulai session untuk cek role
include('../config/database.php'); // Koneksi database

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

// Menangani submit pembaruan profil user
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    
    try {
        // Update nama & email menggunakan prepared statement
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE user_id = ?");
        $stmt->execute([$name, $email, $user_id]);
        
        // Redirect dengan pesan sukses
        header("Location: ../admin/user_detail.php?id=" . $user_id . "&success=Profil user berhasil diperbarui");
        exit();
    } catch (PDOException $e) {
        // Tangani email duplikat atau kesalahan lain melalui redirect dengan query error
        if ($e->getCode() == 23000) {
            header("Location: ../admin/user_detail.php?id=" . $user_id . "&error=Email sudah terdaftar");
        } else {
            header("Location: ../admin/user_detail.php?id=" . $user_id . "&error=Terjadi kesalahan: " . $e->getMessage());
        }
        exit();
    }
}
?>