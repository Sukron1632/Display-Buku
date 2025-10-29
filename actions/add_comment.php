<?php

session_start(); 
include('../config/database.php'); 

// Validasi: pastikan user login dan data komentar lengkap
if (!isset($_SESSION['user_id']) || !isset($_POST['book_id']) || !isset($_POST['comment_text'])) {
    header("Location: ../pages/index.php");
    exit();
}

$book_id = $_POST['book_id'];
$user_id = $_SESSION['user_id'];
$comment_text = $_POST['comment_text'];

// Simpan komentar menggunakan prepared statement
$stmt = $conn->prepare("INSERT INTO comments (book_id, user_id, comment_text) VALUES (?, ?, ?)");
$stmt->execute([$book_id, $user_id, $comment_text]);

// Redirect kembali ke halaman detail buku
header("Location: ../pages/book_detail.php?id=" . $book_id);
exit();
?>