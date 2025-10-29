<?php

session_start();
include('../config/database.php'); 

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

// Menangani submit edit user dari form admin
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    // Cek apakah mengedit diri sendiri
    if ($user_id == $_SESSION['user_id']) {
        header("Location: ../admin/manage_users.php?error=Tidak dapat mengedit profil sendiri");
        exit();
    }
    
    try {
        // Update nama, email, dan role menggunakan prepared statement
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE user_id = ?");
        $stmt->execute([$name, $email, $role, $user_id]);
        
        // Redirect dengan pesan sukses
        header("Location: ../admin/manage_users.php?success=User berhasil diperbarui");
        exit();
    } catch (PDOException $e) {
        // Tangani email duplikat atau kesalahan lain via redirect
        if ($e->getCode() == 23000) {
            header("Location: ../admin/manage_users.php?error=Email sudah terdaftar");
        } else {
            header("Location: ../admin/manage_users.php?error=Terjadi kesalahan: " . $e->getMessage());
        }
        exit();
    }
}
?>