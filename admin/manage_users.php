<?php

session_start(); 
include('../config/database.php'); 

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

$page_title = "Kelola User - Sistem Buku";
include('../includes/header.php'); // Header + navbar admin

// Ambil semua user (urut terbaru) untuk ditampilkan di tabel
$stmt = $conn->prepare("SELECT * FROM users ORDER BY created_at DESC");
$stmt->execute();
$users = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Kelola User</h1>
    <a href="add_user.php" class="btn btn-primary">Tambah User Baru</a>
</div>


<?php if (isset($_GET['success'])): ?>
    <div class="success"><?php echo htmlspecialchars($_GET['success']); ?></div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
<?php endif; ?>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['user_id'] ?></td>
                    <td>
                        <a href="user_detail.php?id=<?= $user['user_id'] ?>" class="user-link">
                            <?= htmlspecialchars($user['name']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <span class="role-badge <?= $user['role'] ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                    <td class="actions">
                        <?php if ($user['role'] === 'admin'): ?>
                            <span class="current-user">Admin (terproteksi)</span> <!-- Sembunyikan aksi untuk admin -->
                        <?php else: ?>
                            <a href="user_detail.php?id=<?= $user['user_id'] ?>" class="btn btn-info">Detail</a>
                            <a href="edit_user.php?id=<?= $user['user_id'] ?>" class="btn btn-edit">Edit</a>
                            <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                <form action="../actions/delete_user.php" method="POST" class="inline-form">
                                    <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                    <button type="submit" class="btn btn-delete" 
                                            onclick="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($user['name']) ?>?')">
                                        Hapus
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="current-user">Anda</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include('../includes/footer.php'); ?>