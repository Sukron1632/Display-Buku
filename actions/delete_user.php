<?php

session_start(); 
include('../config/database.php'); 

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

// Validasi: pastikan user_id tersedia
if (!isset($_POST['user_id'])) {
    header("Location: ../admin/manage_users.php");
    exit();
}

$user_id = $_POST['user_id'];

// Jangan izinkan menghapus diri sendiri untuk mencegah lockout
if ($user_id == $_SESSION['user_id']) {
    header("Location: ../admin/manage_users.php");
    exit();
}

// Hapus user menggunakan prepared statement
$stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);


header("Location: ../admin/manage_users.php");
exit();
?>