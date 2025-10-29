<?php
// Halaman profil pengguna: menampilkan informasi akun dan pembaruan profil dasar
$page_title = "Profil - Sistem Buku";
include('../includes/header.php'); // Header + session + navbar
include('../config/database.php'); // Koneksi database

// Ambil data user berdasarkan user_id dari session (validasi session dilakukan di header)
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Menangani pembaruan profil saat form di-submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name']; // Nama baru
    $email = $_POST['email']; // Email baru
    
    try {
        // Update nama & email menggunakan prepared statement
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE user_id = ?");
        $stmt->execute([$name, $email, $_SESSION['user_id']]);
        
        // Sinkronkan perubahan ke session agar navbar/dll ikut terbarui
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        
        $success = "Profil berhasil diperbarui!"; // Pesan sukses sederhana
    } catch (PDOException $e) {
        // Tangani kemungkinan email duplikat (kode 23000) atau error lainnya
        if ($e->getCode() == 23000) {
            $error = "Email sudah terdaftar!";
        } else {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}
?>

<div class="page-header">
    <h1>Profil Saya</h1>
</div>

<div class="profile-container">  
    <form method="POST" class="profile-form">
        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" disabled>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
        </div>
        
        <div class="form-group">
            <label>Role:</label>
            <input type="text" value="<?= htmlspecialchars($user['role']) ?>" disabled>
        </div>
        
        <div class="form-group">
            <label>Bergabung pada:</label>
            <input type="text" value="<?= date('d M Y H:i', strtotime($user['created_at'])) ?>" disabled>
        </div>
        
        <button type="submit" class="btn">Perbarui Profil</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>