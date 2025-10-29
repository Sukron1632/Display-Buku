<?php

session_start(); 
include('../config/database.php'); 

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

$page_title = "Tambah Buku - Sistem Buku";
include('../includes/header.php'); // Header + navbar admin

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $published_year = $_POST['published_year'];
    $user_id = $_SESSION['user_id'];
    
    // Handle cover image upload (opsional)
    $cover_image = null;
    $image_type = null;
    
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $cover_image = file_get_contents($_FILES['cover_image']['tmp_name']);
    $image_type = $_FILES['cover_image']['type']; // MIME type gambar
    }
    
    try {
            // Simpan buku baru menggunakan prepared statement untuk keamanan
        $stmt = $conn->prepare("
            INSERT INTO books (user_id, title, author, description, published_year, cover_image, image_type) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $title, $author, $description, $published_year, $cover_image, $image_type]);
        
        header("Location: manage_books.php");
        exit();
    } catch (PDOException $e) {
        $error = "Terjadi kesalahan: " . $e->getMessage();
    }
}
?>

<div class="page-header">
    <h1>Tambah Buku Baru</h1>
</div>

<div class="form-container">
    <?php if (isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data" class="book-form">
        <div class="form-group">
            <label>Judul Buku:</label>
            <input type="text" name="title" required>
        </div>
        
        <div class="form-group">
            <label>Penulis:</label>
            <input type="text" name="author" required>
        </div>
        
        <div class="form-group">
            <label>Tahun Terbit:</label>
            <input type="number" name="published_year" min="1000" max="<?= date('Y') ?>" required>
        </div>
        
        <div class="form-group">
            <label>Deskripsi:</label>
            <textarea name="description" rows="5"></textarea>
        </div>
        
        <div class="form-group">
            <label>Cover Image:</label>
            <input type="file" name="cover_image" accept="image/*">
        </div>
        
        <button type="submit" class="btn">Tambah Buku</button>
        <a href="manage_books.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>