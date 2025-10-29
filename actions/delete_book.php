<?php

session_start(); 
include('../config/database.php'); 

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

// Validasi: pastikan book_id tersedia
if (!isset($_POST['book_id'])) {
    header("Location: ../admin/manage_books.php");
    exit();
}

$book_id = $_POST['book_id'];

// Hapus buku menggunakan prepared statement
$stmt = $conn->prepare("DELETE FROM books WHERE book_id = ?");
$stmt->execute([$book_id]);


header("Location: ../admin/manage_books.php");
exit();
?>