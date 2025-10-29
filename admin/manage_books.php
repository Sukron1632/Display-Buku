<?php

session_start(); 
include('../config/database.php'); 

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

$page_title = "Kelola Buku - Sistem Buku";
include('../includes/header.php'); // Header + navbar admin

// Pagination: 5 buku per halaman untuk tabel buku
$perPage = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Hitung total buku untuk menghitung jumlah halaman
$totalStmt = $conn->query("SELECT COUNT(*) FROM books");
$totalBooks = (int)$totalStmt->fetchColumn();
$totalPages = (int)ceil($totalBooks / $perPage);

// Ambil buku untuk halaman saat ini
$stmt = $conn->prepare("
    SELECT b.*, u.name AS uploader_name,
           COUNT(l.like_id) AS like_count
    FROM books b
    LEFT JOIN users u ON b.user_id = u.user_id
    LEFT JOIN likes l ON b.book_id = l.book_id
    GROUP BY b.book_id
    ORDER BY b.created_at DESC
    LIMIT :limit OFFSET :offset
");
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT); // Batasi baris per halaman
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT); // Mulai dari offset
$stmt->execute();
$books = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Kelola Buku</h1>
    <a href="add_book.php" class="btn btn-primary">Tambah Buku Baru</a>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Cover</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Uploader</th>
                <th>Likes</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): // Loop baris buku ?>
                <tr>
                    <td>
                        <?php if ($book['cover_image']): ?>
                            <img src="data:<?= $book['image_type'] ?>;base64,<?= base64_encode($book['cover_image']) ?>" 
                                 alt="Cover" class="table-cover">
                        <?php else: ?>
                            <div class="table-cover placeholder">No Cover</div>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= htmlspecialchars($book['published_year']) ?></td>
                    <td><?= htmlspecialchars($book['uploader_name']) ?></td>
                    <td><?= $book['like_count'] ?></td>
                    <td class="actions">
                        <a href="edit_book.php?id=<?= $book['book_id'] ?>" class="btn btn-edit">Edit</a>
                        <form action="../actions/delete_book.php" method="POST" class="inline-form">
                            <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                            <button type="submit" class="btn btn-delete" 
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): // Navigasi pagination jika perlu ?>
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

<?php include('../includes/footer.php');  ?>
