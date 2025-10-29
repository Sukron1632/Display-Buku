<?php

session_start();
// Hancurkan semua data session untuk logout pengguna
session_destroy();

header("Location: login.php");
exit();
?>