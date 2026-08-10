<?php
// Memulai / mendeteksi session aktif
session_start();

// Menghapus semua data session yang disimpan di server (menghancurkan session)
session_destroy();

// Mengarahkan pengguna kembali ke halaman login setelah keluar
header("Location: login.php");
exit; // Menghentikan eksekusi script selanjutnya
?>