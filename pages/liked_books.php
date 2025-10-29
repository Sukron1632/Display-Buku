<?php
// Halaman daftar buku yang disukai oleh user saat ini dengan pagination
$page_title = "Buku Disukai - Sistem Buku"; // Judul halaman
include('../includes/header.php'); // Header + session + navbar
include('../config/database.php'); // Koneksi database

// Pagination: 2 baris x 4 kartu = 8 buku per halaman
$perPage = 8;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Hitung total buku yang disukai user (unik per buku) untuk kebutuhan pagination
$totalStmt = $conn->prepare("
    SELECT COUNT(DISTINCT b.book_id)
    FROM books b
    JOIN likes l ON b.book_id = l.book_id
    WHERE l.user_id = :uid
");
$totalStmt->bindValue(':uid', (int)$_SESSION['user_id'], PDO::PARAM_INT); // Ikat user id aktif
$totalStmt->execute();
$totalBooks = (int)$totalStmt->fetchColumn();
$totalPages = (int)ceil($totalBooks / $perPage);

// Ambil buku yang disukai user beserta total like dari semua user
$stmt = $conn->prepare("
    SELECT b.*, u.name as uploader_name,
           COUNT(l2.like_id) as like_count,
           TRUE as is_liked
    FROM books b
    JOIN likes l ON b.book_id = l.book_id AND l.user_id = :uid
    LEFT JOIN users u ON b.user_id = u.user_id
    LEFT JOIN likes l2 ON b.book_id = l2.book_id
    GROUP BY b.book_id
    ORDER BY l.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':uid', (int)$_SESSION['user_id'], PDO::PARAM_INT); // User yang sedang login
$stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT); // Batas per halaman
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT); // Offset halaman
$stmt->execute();
$books = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Buku yang Disukai</h1>
</div>

<?php if (empty($books)): ?>
    <div class="empty-state">
        <p>Anda belum menyukai buku apapun.</p>
        <a href="index.php" class="btn">Jelajahi Buku</a>
    </div>
<?php else: ?>
    <div class="books-grid">
        <?php foreach ($books as $book): // Render kartu buku yang sudah disukai ?>
            <div class="book-card">
                <?php if ($book['cover_image']): ?>
                    <img src="data:<?= $book['image_type'] ?>;base64,<?= base64_encode($book['cover_image']) ?>" 
                         alt="Cover <?= htmlspecialchars($book['title']) ?>" class="book-cover">
                <?php else: ?>
                    <div class="book-cover placeholder">No Cover</div>
                <?php endif; ?>
                
                <div class="book-info">
                    <h3><?= htmlspecialchars($book['title']) ?></h3>
                    <p class="book-author">Oleh: <?= htmlspecialchars($book['author']) ?></p>
                    <p class="book-year">Tahun: <?= htmlspecialchars($book['published_year']) ?></p>
                    <p class="book-uploader">Diunggah oleh: <?= htmlspecialchars($book['uploader_name']) ?></p>
                    
                    <div class="book-actions">
                        <form action="../actions/like_book.php" method="POST" class="like-form">
                            <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                            <button type="submit" class="btn-like <?= $book['is_liked'] ? 'liked' : '' ?>">
                                ❤️ <?= $book['like_count'] ?>
                            </button>
                        </form>
                        
                        <a href="book_detail.php?id=<?= $book['book_id'] ?>" class="btn btn-primary">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if ($totalPages > 1): // Pagination jika halaman lebih dari 1 ?>
        <div class="pagination">
            <?php $prev = max(1, $page - 1); $next = min($totalPages, $page + 1); ?>
            <?php if ($page > 1): ?>
                <a href="?page=<?= $prev ?>">&laquo; Prev</a>
            <?php else: ?>
                <span>&laquo; Prev</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): // Next aktif jika belum di halaman terakhir ?>
                <a href="?page=<?= $next ?>">Next &raquo;</a>
            <?php else: ?>
                <span>Next &raquo;</span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php include('../includes/footer.php'); // Footer & penutup container ?>