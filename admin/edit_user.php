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
$page_title = "Edit User - Sistem Buku";
include('../includes/header.php'); // Header + navbar admin

// Ambil data user yang akan diedit
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "<div class='error'>User tidak ditemukan!</div>";
    include('../includes/footer.php');
    exit();
}

// Cek apakah mengedit diri sendiri (untuk menampilkan peringatan)
$is_self = ($user['user_id'] == $_SESSION['user_id']);
?>

<div class="page-header">
    <h1>Edit User</h1>
</div>

<div class="form-container">
    <?php if (isset($_GET['error'])): ?>
        <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>
    
    <?php if ($is_self): ?>
        <div class="warning">
            <strong>Perhatian:</strong> Anda sedang mengedit profil sendiri. Beberapa fitur mungkin terbatas.
        </div>
    <?php endif; ?>
    
    <form action="../actions/edit_user.php" method="POST" class="user-form">
        <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
        
        <div class="form-group">
            <label>Nama Lengkap:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Role:</label>
            <input type="text" value="User" disabled>
            <input type="hidden" name="role" value="user">
            <small>Role ditetapkan sebagai <strong>User</strong> dan tidak dapat diubah.</small>
        </div>
        
        <div class="form-group">
            <label>Bergabung pada:</label>
            <input type="text" value="<?= date('d M Y H:i', strtotime($user['created_at'])) ?>" disabled>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn">Update User</button>
            <a href="manage_users.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include('../includes/footer.php'); ?>