<?php
// =======================================================
// Sistem Keamanan & Autentikasi Pengguna (Otorisasi)
// =======================================================

// Memeriksa apakah session PHP belum dimulai. Jika belum, aktifkan session_start()
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Memeriksa apakah pengguna sudah login (dengan mengecek adanya session 'id_user')
if (!isset($_SESSION['id_user'])) {
    // Jika tidak ada session 'id_user', tendang pengguna ke halaman login
    $path = "login.php";
    // Cek jika file login berada di luar subfolder (untuk file yang berada di folder modul)
    if (file_exists("../login.php")) {
        $path = "../login.php";
    }
    // Redirect otomatis ke halaman login
    header("Location: " . $path);
    exit; // Hentikan script agar kode di bawahnya tidak dieksekusi
}

// Fungsi untuk membatasi akses halaman tertentu khusus untuk administrator / pustakawan
function restrict_to_admin() {
    // Memeriksa jika role pengguna tidak diset atau bukan 'admin'
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        // Jika bukan admin, arahkan ke dashboard
        $path = "dashboard.php";
        if (file_exists("../dashboard.php")) {
            $path = "../dashboard.php";
        }
        // Tampilkan peringatan pesan alert JS dan alihkan lokasi halaman
        echo "<script>
            alert('Akses ditolak! Menu ini hanya untuk Admin/Pustakawan.');
            window.location='" . $path . "';
        </script>";
        exit; // Hentikan script setelah menampilkan alert
    }
}
?>
