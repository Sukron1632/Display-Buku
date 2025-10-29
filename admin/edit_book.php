<?php

session_start(); 
include('../config/database.php'); 

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

// Validasi parameter id buku, redirect jika tidak ada
if (!isset($_GET['id'])) {
    
    header("Location: manage_books.php");
    exit();
}

$book_id = $_GET['id'];
$page_title = "Edit Buku - Sistem Buku";
include('../includes/header.php'); // Header + navbar admin

// Ambil data buku yang akan diedit
$stmt = $conn->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

// Jika buku tidak ditemukan, tampilkan pesan dan hentikan eksekusi
if (!$book) {
    echo "<div class='error'>Buku tidak ditemukan!</div>";
    include('../includes/footer.php');
    exit();
}

// Menangani submit form pembaruan data buku
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $published_year = $_POST['published_year'];
    
    // Handle cover image update jika ada file baru diunggah
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $cover_image = file_get_contents($_FILES['cover_image']['tmp_name']);
        $image_type = $_FILES['cover_image']['type'];
        
        $stmt = $conn->prepare("
            UPDATE books SET title = ?, author = ?, description = ?, published_year = ?, 
                           cover_image = ?, image_type = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE book_id = ?
        ");
        $stmt->execute([$title, $author, $description, $published_year, $cover_image, $image_type, $book_id]);
    } else {
        $stmt = $conn->prepare("
            UPDATE books SET title = ?, author = ?, description = ?, published_year = ?, 
                           updated_at = CURRENT_TIMESTAMP 
            WHERE book_id = ?
        ");
        $stmt->execute([$title, $author, $description, $published_year, $book_id]);
    }
    
    header("Location: manage_books.php");
    exit();
}
?>

<div class="page-header">
    <h1>Edit Buku</h1>
</div>

<div class="form-container">
    <form method="POST" enctype="multipart/form-data" class="book-form">
        <div class="form-group">
            <label>Judul Buku:</label>
            <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Penulis:</label>
            <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Tahun Terbit:</label>
            <input type="number" name="published_year" value="<?= htmlspecialchars($book['published_year']) ?>" 
                   min="1000" max="<?= date('Y') ?>" required>
        </div>
        
        <div class="form-group">
            <label>Deskripsi:</label>
            <textarea name="description" rows="5"><?= htmlspecialchars($book['description']) ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Cover Image:</label>
            <?php if ($book['cover_image']): ?>
                <div class="current-cover">
                    <img src="data:<?= $book['image_type'] ?>;base64,<?= base64_encode($book['cover_image']) ?>" 
                         alt="Current Cover" class="cover-preview">
                    <p>Cover saat ini</p>
                </div>
            <?php endif; ?>
            <input type="file" name="cover_image" accept="image/*">
            <small>Biarkan kosong untuk tidak mengubah cover</small>
        </div>
        
        <button type="submit" class="btn">Update Buku</button>
        <a href="manage_books.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>