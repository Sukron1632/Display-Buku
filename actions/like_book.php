<?php

session_start(); 
include('../config/database.php'); 

// Validasi: pastikan user login dan book_id tersedia
if (!isset($_SESSION['user_id']) || !isset($_POST['book_id'])) {
    header("Location: ../pages/index.php");
    exit();
}

$book_id = $_POST['book_id'];
$user_id = $_SESSION['user_id'];

// Cek apakah user sudah me-like buku ini
$stmt = $conn->prepare("SELECT * FROM likes WHERE book_id = ? AND user_id = ?");
$stmt->execute([$book_id, $user_id]);
$existing_like = $stmt->fetch();

if ($existing_like) {
    // Unlike: hapus record like
    $stmt = $conn->prepare("DELETE FROM likes WHERE book_id = ? AND user_id = ?");
    $stmt->execute([$book_id, $user_id]);
} else {
    // Like: tambah record like baru
    $stmt = $conn->prepare("INSERT INTO likes (book_id, user_id) VALUES (?, ?)");
    $stmt->execute([$book_id, $user_id]);
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>