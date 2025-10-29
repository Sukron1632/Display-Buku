<?php
// Halaman admin: tambah user baru (role terkunci sebagai user)
session_start(); // Mulai session untuk cek role
include('../config/database.php'); // Koneksi database

// Cek role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/index.php");
    exit();
}

$page_title = "Tambah User - Sistem Buku";
include('../includes/header.php'); // Header + navbar admin
?>

<div class="page-header">
    <h1>Tambah User Baru</h1>
</div>

<div class="form-container">
    <?php if (isset($_GET['error'])): ?>
        <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>
    
    <form action="../actions/add_user.php" method="POST" class="user-form">
        <div class="form-group">
            <label>Nama Lengkap:</label>
            <input type="text" name="name" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required minlength="6">
            <small>Minimal 6 karakter</small>
        </div>
        
        <div class="form-group">
            <label>Role:</label>
            <input type="text" value="User" disabled>
            <input type="hidden" name="role" value="user">
            <small>Role ditetapkan sebagai <strong>User</strong> dan tidak dapat diubah.</small>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn">Tambah User</button>
            <a href="manage_users.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include('../includes/footer.php'); ?>