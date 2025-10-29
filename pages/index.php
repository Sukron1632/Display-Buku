<?php
// Halaman beranda: menampilkan daftar buku dengan pagination dan informasi like
$page_title = "Beranda - Sistem Buku";
include('../includes/header.php'); // Memuat header, session check, dan navbar
include('../config/database.php'); // Koneksi ke database

// Pagination: batasi 2 baris x 4 kartu = 8 buku per halaman
$perPage = 8;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Hitung total buku untuk pagination
$totalStmt = $conn->query("SELECT COUNT(*) FROM books");
$totalBooks = (int) $totalStmt->fetchColumn();
$totalPages = (int) ceil($totalBooks / $perPage);

// Ambil buku dengan informasi uploader, jumlah like, dan status like (is_liked), dibatasi sesuai halaman
$stmt = $conn->prepare("
    SELECT b.*, u.name as uploader_name,
           COUNT(l.like_id) as like_count,
           EXISTS(SELECT 1 FROM likes WHERE book_id = b.book_id AND user_id = :uid) as is_liked
    FROM books b
    LEFT JOIN users u ON b.user_id = u.user_id
    LEFT JOIN likes l ON b.book_id = l.book_id
    GROUP BY b.book_id
    ORDER BY b.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':uid', (int)$_SESSION['user_id'], PDO::PARAM_INT);
// :uid digunakan untuk menghitung status like oleh user saat ini
$stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
// :limit membatasi jumlah baris yang diambil per halaman
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
// :offset menentukan titik awal pengambilan data berdasarkan nomor halaman
$stmt->execute();
$books = $stmt->fetchAll(); // Ambil seluruh hasil untuk halaman aktif
?>

<div class="page-header">
    <h1>Daftar Buku</h1>
    <h2>Selamat datang, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>
</div>

<div class="books-grid">
    <?php foreach ($books as $book): // Render setiap buku sebagai kartu ?>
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

<?php if ($totalPages > 1): // Tampilkan navigasi pagination jika ada lebih dari 1 halaman ?>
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

        <?php if ($page < $totalPages): // Tombol Next aktif jika belum di halaman terakhir ?>
            <a href="?page=<?= $next ?>">Next &raquo;</a>
        <?php else: ?>
            <span>Next &raquo;</span>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include('../includes/footer.php'); // Footer & penutup container ?>