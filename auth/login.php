<?php
// Memulai session untuk menyimpan status login pengguna
session_start();
// Memuat konfigurasi koneksi database
include('../config/database.php');

// Menangani submit form login via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email']; // Email yang diinput pengguna
    $password = $_POST['password']; // Password yang diinput pengguna
    
    // Mengambil data user berdasarkan email menggunakan prepared statement untuk mencegah SQL Injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    // Validasi kredensial: password_verify() membandingkan password input dengan hash di database
    if ($user && password_verify($password, $user['password'])) {
        // Simpan informasi penting ke session untuk identitas dan otorisasi
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // Redirect sesuai role: admin ke kelola buku, user ke beranda
        if ($user['role'] === 'admin') {
            header("Location: ../admin/manage_books.php");
        } else {
            header("Location: ../pages/index.php");
        }
        exit();
    } else {
        // Tampilkan error generik jika email/password tidak cocok
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-form">
            <h2>Login</h2>
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn">Login</button>
            </form>
            <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
        </div>
    </div>
</body>
</html>