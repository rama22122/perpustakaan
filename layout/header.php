<?php
// Memulai session PHP jika session belum aktif di server
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Pengaturan Dynamic Base URL (Mendeteksi alamat root project secara dinamis)

// 1. Deteksi protokol (http atau https)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
// 2. Deteksi letak folder project relatif terhadap root htdocs server
$project_root = str_replace('\\', '/', dirname(__DIR__));
$doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$path_prefix = str_ireplace($doc_root, '', $project_root);
$path_prefix = '/' . ltrim($path_prefix, '/');
// 3. Gabungkan menjadi alamat URL lengkap (misal: http://localhost/perpus/)
$base_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . rtrim($path_prefix, '/') . "/";


// Menentukan Halaman Aktif (Untuk menandai menu sidebar yang sedang dibuka)

$current_page = basename($_SERVER['PHP_SELF']); // Nama file aktif saat ini (contoh: dashboard.php)
$current_dir = basename(dirname($_SERVER['PHP_SELF'])); // Nama folder aktif saat ini
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Mengambil judul halaman dinamis jika diset di file asal, jika tidak default 'Sistem Perpustakaan' -->
    <title><?= isset($page_title) ? $page_title : "Sistem Perpustakaan"; ?></title>
    
    <!-- Google Fonts: Memakai Outfit font agar tampilan serasi modern -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
        
    <!-- Bootstrap 5 CSS: Framework antarmuka responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6: Library ikon grafis -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <!-- File CSS kustom buatan sendiri untuk layout & styling sidebar perpustakaan -->
    <link rel="stylesheet" href="<?= $base_url; ?>assets/css/style.css">
</head>

<body>

    <div class="app-container">
        <!-- ======================================================= -->
        <!-- SIDEBAR NAVIGASI UTAMA                                  -->
        <!-- ======================================================= -->
        <aside class="app-sidebar">
            <!-- Brand / Logo Aplikasi di Bagian Atas Sidebar -->
            <div class="sidebar-brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
                <div class="brand-text">
                    <span class="brand-title">PERPUSTAKAAN</span>
                    <span class="brand-subtitle">Smart Library</span>
                </div>
            </div>

            <!-- Daftar Menu Navigasi Sidebar -->
            <nav class="sidebar-nav">
                <div class="nav-section">MENU UTAMA</div>
                <!-- Menu Beranda: Aktif jika halaman adalah dashboard.php -->
                <a href="<?= $base_url; ?>dashboard.php"
                    class="nav-item <?= ($current_page == 'dashboard.php' && $current_dir == basename(dirname(__DIR__))) ? 'active' : ''; ?>">
                    <i class="fa-solid fa-house-chimney icon"></i>
                    <span>Beranda</span>
                </a>

                <!-- PEMBATASAN MENU BERDASARKAN LEVEL AKSES (ROLE) -->
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <!-- Menu Khusus untuk Admin (Petugas Perpustakaan) -->
                    <div class="nav-section">MASTER DATA</div>

                    <!-- Kelola Anggota -->
                    <a href="<?= $base_url; ?>anggota/index.php"
                        class="nav-item <?= ($current_dir == 'anggota') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-users icon"></i>
                        <span>Kelola Anggota</span>
                    </a>

                    <!-- Kelola Buku -->
                    <a href="<?= $base_url; ?>buku/index.php"
                        class="nav-item <?= ($current_dir == 'buku') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-book icon"></i>
                        <span>Kelola Buku</span>
                    </a>

                    <!-- Kelola User (Admin / Petugas) -->
                    <a href="<?= $base_url; ?>user/index.php"
                        class="nav-item <?= ($current_dir == 'user') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-user-gear icon"></i>
                        <span>Kelola User</span>
                    </a>

                    <!-- Kelola Kategori Buku -->
                    <a href="<?= $base_url; ?>kategori/index.php"
                        class="nav-item <?= ($current_dir == 'kategori') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-tags icon"></i>
                        <span>Kelola Kategori</span>
                    </a>

                    <!-- Kelola Setting Denda -->
                    <a href="<?= $base_url; ?>denda/index.php"
                        class="nav-item <?= ($current_dir == 'denda') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-circle-dollar-to-slot icon"></i>
                        <span>Kelola Denda</span>
                    </a>

                    <div class="nav-section">TRANSAKSI</div>
                    <!-- Kelola Peminjaman Buku (Daftar peminjaman aktif & form peminjaman baru) -->
                    <a href="<?= $base_url; ?>transaksi/index.php"
                        class="nav-item <?= (($current_page == 'index.php' || $current_page == 'peminjaman.php') && $current_dir == 'transaksi') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-receipt icon"></i>
                        <span>Kelola Peminjaman</span>
                    </a>

                    <!-- Kelola Pengembalian Buku (Daftar riwayat & proses input pengembalian) -->
                    <a href="<?= $base_url; ?>transaksi/pengembalian.php"
                        class="nav-item <?= ($current_page == 'pengembalian.php' && $current_dir == 'transaksi') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-rotate-left icon"></i>
                        <span>Kelola Pengembalian</span>
                    </a>

                    <div class="nav-section">LAPORAN</div>
                    <!-- Cetak Laporan-Laporan -->
                    <a href="<?= $base_url; ?>laporan/index.php"
                        class="nav-item <?= ($current_dir == 'laporan') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-print icon"></i>
                        <span>Cetak Laporan</span>
                    </a>
                <?php else: ?>
                    <!-- Menu Khusus untuk Anggota (Siswa/Mahasiswa/Umum) -->
                    <div class="nav-section">LAYANAN</div>
                    
                    <!-- Peminjaman Buku Mandiri / Katalog Buku -->
                    <a href="<?= $base_url; ?>buku/index.php"
                        class="nav-item <?= ($current_dir == 'buku') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-handshake icon"></i>
                        <span>Pinjam Buku</span>
                    </a>
                    
                    <!-- Riwayat Peminjaman Pribadi -->
                    <a href="<?= $base_url; ?>transaksi/riwayat.php"
                        class="nav-item <?= ($current_page == 'riwayat.php') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-clock-rotate-left icon"></i>
                        <span>Riwayat Saya</span>
                    </a>
                <?php endif; ?>
            </nav>

            <!-- Footer Sidebar: Menampilkan Informasi User Login saat ini & Tombol Logout -->
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fa-solid fa-circle-user"></i>
                    </div>
                    <div class="user-details">
                        <!-- Menampilkan nama user dengan fungsi htmlspecialchars agar aman dari XSS -->
                        <span class="user-name"><?= htmlspecialchars($_SESSION['nama']); ?></span>
                        <span class="user-role"><?= ucfirst($_SESSION['role']); ?></span>
                    </div>
                </div>
                <!-- Tombol Logout dengan konfirmasi Javascript -->
                <a href="<?= $base_url; ?>logout.php" class="logout-btn"
                    onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </aside>

        <!-- ======================================================= -->
        <!-- AREA KONTEN UTAMA                                      -->
        <!-- ======================================================= -->
        <main class="app-main">
            <!-- Top Navbar Header (Header bagian atas) -->
            <header class="app-header shadow-sm">
                <div class="header-left">
                    <h4 class="header-title"><?= isset($page_title) ? $page_title : "Beranda Utama"; ?></h4>
                </div>
                <div class="header-right">
                    <!-- Menampilkan badge role pengguna saat ini -->
                    <span class="badge badge-role bg-gradient">
                        <i class="fa-solid fa-shield-halved me-1"></i> <?= ucfirst($_SESSION['role']); ?> System
                    </span>
                </div>
            </header>

            <!-- Wadah (Container) Tempat Isi Konten Masing-masing Halaman -->
            <div class="content-body">