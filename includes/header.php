<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Sistem Buku'; ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php
    // Mulai session hanya jika belum aktif untuk menghindari notice "session already active"
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Validasi autentikasi: jika belum login, paksa ke halaman login
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
    
    // Render navbar berdasarkan role pengguna (admin atau user)
    if ($_SESSION['role'] == 'admin') {
        include('navbar_admin.php');
    } else {
        include('navbar_user.php');
    }
    ?>
    
    <!-- Wrapper konten utama: dibuka di header, ditutup di footer -->
    <div class="container">