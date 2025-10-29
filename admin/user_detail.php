<?php

session_start(); 
include('../config/database.php'); 

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

// Validasi parameter id user, redirect jika tidak ada
if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$user_id = $_GET['id'];
$page_title = "Detail User - Sistem Buku";
include('../includes/header.php'); // Header + navbar admin

// Ambil data user untuk ditampilkan
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "<div class='error'>User tidak ditemukan!</div>";
    include('../includes/footer.php');
    exit();
}

// Ambil statistik user ( komentar, like) via agregasi
$stmt = $conn->prepare("
    SELECT 
        COUNT(DISTINCT b.book_id) as total_books,
        COUNT(DISTINCT c.comment_id) as total_comments,
        COUNT(DISTINCT l.like_id) as total_likes
    FROM users u
    LEFT JOIN books b ON u.user_id = b.user_id
    LEFT JOIN comments c ON u.user_id = c.user_id
    LEFT JOIN likes l ON u.user_id = l.user_id
    WHERE u.user_id = ?
");
$stmt->execute([$user_id]);
$stats = $stmt->fetch();
?>

<div class="page-header">
    <h1>Detail User</h1>
    <div class="header-actions">
        <a href="edit_user.php?id=<?= $user['user_id'] ?>" class="btn btn-edit">Edit User</a>
        <a href="manage_users.php" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="user-detail-container">
    <?php if (isset($_GET['success'])): ?>
        <div class="success"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <div class="user-profile-grid">
        <div class="user-info-card">
            <h2>Informasi Profil</h2>
            <div class="info-group">
                <label>Nama:</label>
                <span><?= htmlspecialchars($user['name']) ?></span>
            </div>
            <div class="info-group">
                <label>Email:</label>
                <span><?= htmlspecialchars($user['email']) ?></span>
            </div>
            <div class="info-group">
                <label>Role:</label>
                <span class="role-badge <?= $user['role'] ?>">
                    <?= ucfirst($user['role']) ?>
                </span>
            </div>
            <div class="info-group">
                <label>Bergabung:</label>
                <span><?= date('d M Y H:i', strtotime($user['created_at'])) ?></span>
            </div>
        </div>

        <div class="user-stats-card">
            <h2>Statistik</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number"><?= $stats['total_comments'] ?></div>
                    <div class="stat-label">Komentar</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?= $stats['total_likes'] ?></div>
                    <div class="stat-label">Like Diberikan</div>
                </div>
            </div>
        </div>
    </div>



</div>

<?php include('../includes/footer.php'); ?>