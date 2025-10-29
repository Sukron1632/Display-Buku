<?php
// Halaman detail buku: menampilkan informasi lengkap buku, tombol like, dan komentar
$page_title = "Detail Buku - Sistem Buku"; // Judul halaman
include('../includes/header.php'); // Header + session + navbar
include('../config/database.php'); // Koneksi database

// Validasi parameter: pastikan id buku tersedia, jika tidak redirect ke beranda
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$book_id = $_GET['id'];

// Ambil detail buku beserta uploader, jumlah like, dan status like user
$stmt = $conn->prepare("
    SELECT b.*, u.name as uploader_name, 
           COUNT(l.like_id) as like_count,
           EXISTS(SELECT 1 FROM likes WHERE book_id = b.book_id AND user_id = ?) as is_liked
    FROM books b 
    LEFT JOIN users u ON b.user_id = u.user_id 
    LEFT JOIN likes l ON b.book_id = l.book_id 
    WHERE b.book_id = ?
    GROUP BY b.book_id
");
$stmt->execute([$_SESSION['user_id'], $book_id]);
$book = $stmt->fetch();

// Jika buku tidak ditemukan, tampilkan pesan error dan hentikan eksekusi
if (!$book) {
    echo "<div class='error'>Buku tidak ditemukan!</div>";
    include('../includes/footer.php');
    exit();
}

// Ambil komentar untuk buku ini beserta nama user pengomentar
$stmt = $conn->prepare("
    SELECT c.*, u.name as user_name 
    FROM comments c 
    JOIN users u ON c.user_id = u.user_id 
    WHERE c.book_id = ? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$book_id]);
$comments = $stmt->fetchAll();
?>

<div class="book-detail">
    <div class="book-header">
        <?php if ($book['cover_image']): ?>
            <img src="data:<?= $book['image_type'] ?>;base64,<?= base64_encode($book['cover_image']) ?>" 
                 alt="Cover <?= htmlspecialchars($book['title']) ?>" class="book-cover-large">
        <?php else: ?>
            <div class="book-cover-large placeholder">No Cover</div>
        <?php endif; ?>
        
        <div class="book-info">
            <h1><?= htmlspecialchars($book['title']) ?></h1>
            <p class="book-author">Oleh: <?= htmlspecialchars($book['author']) ?></p>
            <p class="book-year">Tahun: <?= htmlspecialchars($book['published_year']) ?></p>
            <p class="book-uploader">Diunggah oleh: <?= htmlspecialchars($book['uploader_name']) ?></p>
            
            <div class="book-description">
                <h3>Deskripsi</h3>
                <p><?= nl2br(htmlspecialchars($book['description'] ?: 'Tidak ada deskripsi')) ?></p>
            </div>
            
            <form action="../actions/like_book.php" method="POST" class="like-form"> <!-- Form like/unlike buku -->
                <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                <button type="submit" class="btn-like <?= $book['is_liked'] ? 'liked' : '' ?>">
                    ❤️ <?= $book['like_count'] ?>
                </button>
            </form>
        </div>
    </div>
    
    <div class="comments-section">
        <h2>Komentar</h2>
        
        <form action="../actions/add_comment.php" method="POST" class="comment-form"> <!-- Tambah komentar baru -->
            <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
            <textarea name="comment_text" placeholder="Tulis komentar Anda..." required></textarea>
            <button type="submit" class="btn">Kirim Komentar</button>
        </form>
        
        <div class="comments-list">
            <?php foreach ($comments as $comment): // Render daftar komentar terbaru ?>
                <div class="comment">
                    <div class="comment-header">
                        <strong><?= htmlspecialchars($comment['user_name']) ?></strong>
                        <span class="comment-date"><?= date('d M Y H:i', strtotime($comment['created_at'])) ?></span>
                    </div>
                    <p><?= nl2br(htmlspecialchars($comment['comment_text'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>