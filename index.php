<?php

session_start(); 
if (isset($_SESSION['user_id'])) {
    // Jika sudah login, arahkan ke halaman beranda terproteksi
    header("Location: pages/index.php");
    exit();
} else {

    header("Location: auth/login.php");
    exit();
}
?>