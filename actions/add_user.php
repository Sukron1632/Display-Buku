<?php
// Aksi admin menambahkan user baru (role dipaksa sebagai 'user')
session_start(); // Mulai session untuk cek role
include('../config/database.php'); // Koneksi database

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

// Proses hanya untuk metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin/add_user.php");
    exit();
}

// Ambil input dari form
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Validasi sederhana: pastikan semua field diisi
if ($name === '' || $email === '' || $password === '') {
    header("Location: ../admin/add_user.php?error=Nama, email, dan password wajib diisi");
    exit();
}

// Hash password untuk keamanan
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Role dipaksa menjadi 'user' terlepas dari input form
$role = 'user';

try {
    // Simpan user baru menggunakan prepared statement
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $hashedPassword, $role]);

    // Redirect ke daftar user dengan pesan sukses
    header("Location: ../admin/manage_users.php?success=User berhasil ditambahkan");
    exit();
} catch (PDOException $e) {
    // Tangani email duplikat (kode 23000) atau kesalahan lainnya
    if ($e->getCode() == 23000) {
        header("Location: ../admin/add_user.php?error=Email sudah terdaftar");
    } else {
        header("Location: ../admin/add_user.php?error=Terjadi kesalahan: " . urlencode($e->getMessage()));
    }
    exit();
}
