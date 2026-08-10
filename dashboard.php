<?php
// Menyertakan sistem keamanan otentikasi (memastikan user sudah login)
include "config/auth.php";
// Menyertakan koneksi database
include "config/koneksi.php";

// Menentukan judul halaman yang akan dibaca oleh layout/header.php
$page_title = "Beranda Utama - PERPUSTAKAAN";
include "layout/header.php";

// Mengambil data role dan id_anggota dari session login aktif
$role = $_SESSION['role'];
$id_anggota = $_SESSION['id_anggota'];


// 1. STATISTIK DATA (Menghitung Total Data)

// Menghitung jumlah total koleksi buku yang terdaftar di perpustakaan
$buku_stat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM buku"));

if ($role === 'admin') {
    // Statistik Khusus Admin:
    // Menghitung jumlah total anggota terdaftar
    $anggota_stat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM anggota"));
    
    // Menghitung jumlah buku yang sedang dipinjam (transaksi aktif yang belum dikembalikan)
    $pinjam_stat = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT COUNT(*) AS total 
        FROM peminjaman p 
        WHERE p.tanggal_dikembalikan IS NULL
    "));
    
    // Menghitung jumlah total transaksi pengembalian yang sudah selesai
    $kembali_stat = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT COUNT(*) AS total 
        FROM peminjaman p 
        WHERE p.tanggal_dikembalikan IS NOT NULL
    "));
} else {
    // Statistik Khusus Anggota (Non-Admin):
    // Menghitung buku yang sedang aktif dipinjam oleh anggota bersangkutan
    $pinjam_saya = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT COUNT(*) AS total 
        FROM peminjaman p 
        WHERE p.id_anggota='$id_anggota' AND p.tanggal_dikembalikan IS NULL
    "));
    
    // Menghitung seluruh riwayat peminjaman buku yang pernah dilakukan anggota bersangkutan
    $riwayat_saya = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE id_anggota='$id_anggota'"));
    
    // Menghitung jumlah total nominal denda dari buku-buku yang SUDAH dikembalikan oleh anggota ini
    $denda_res = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT SUM(denda) AS total 
        FROM peminjaman p 
        WHERE p.id_anggota='$id_anggota' AND p.tanggal_dikembalikan IS NOT NULL
    "));
    $denda_saya = $denda_res['total'] ? $denda_res['total'] : 0;
    
    // Menghitung "Denda Berjalan" untuk buku yang TERLAMBAT dan BELUM dikembalikan hingga HARI INI
    $running_query = mysqli_query($conn, "
        SELECT dp.tgl_kembali, p.nominal_denda 
        FROM peminjaman p 
        JOIN detail_pinjam dp ON p.id_pinjam = dp.id_pinjam 
        WHERE p.id_anggota='$id_anggota' AND p.tanggal_dikembalikan IS NULL
    ");
    $today = date('Y-m-d');
    while ($run = mysqli_fetch_assoc($running_query)) {
        // Menghitung selisih hari antara hari ini dengan batas tanggal harus kembali
        $selisih = (strtotime($today) - strtotime($run['tgl_kembali'])) / 86400;
        if ($selisih > 0) {
            // Jika hari ini melewati batas kembali, tambahkan denda berjalan (selisih hari * tarif denda)
            $denda_saya += floor($selisih) * $run['nominal_denda'];
        }
    }
}
?>

<!-- TAMPILAN WIDGET STATISTIK (CARD STATS) -->
<div class="row g-4">
    <!-- Card: Total Buku (Tampil untuk Admin & Anggota) -->
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white shadow-sm border-0">
            <div class="card-body p-3">
                <span class="text-uppercase small fw-bold text-white-50">Total Buku</span>
                <h2 class="display-6 fw-bold my-2"><?= $buku_stat['total']; ?></h2>
                <span class="small"><i class="fa-solid fa-circle-info me-1"></i> Data buku terdaftar</span>
            </div>
            <div class="stat-icon"><i class="fa-solid fa-book"></i></div>
        </div>
    </div>

    <?php if ($role === 'admin'): ?>
        <!-- Card Khusus Admin: Total Anggota -->
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white shadow-sm border-0">
                <div class="card-body p-3">
                    <span class="text-uppercase small fw-bold text-white-50">Total Anggota</span>
                    <h2 class="display-6 fw-bold my-2"><?= $anggota_stat['total']; ?></h2>
                    <span class="small"><i class="fa-solid fa-circle-check me-1"></i> Anggota aktif</span>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
            </div>
        </div>

        <!-- Card Khusus Admin: Jumlah Buku Sedang Dipinjam -->
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-dark shadow-sm border-0">
                <div class="card-body p-3">
                    <span class="text-uppercase small fw-bold text-dark-50">Sedang Dipinjam</span>
                    <h2 class="display-6 fw-bold my-2 text-dark"><?= $pinjam_stat['total']; ?></h2>
                    <span class="small text-dark-50"><i class="fa-solid fa-hourglass-half me-1"></i> Transaksi berjalan</span>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
            </div>
        </div>

        <!-- Card Khusus Admin: Total Pengembalian Selesai -->
        <div class="col-md-3">
            <div class="card stat-card bg-danger text-white shadow-sm border-0">
                <div class="card-body p-3">
                    <span class="text-uppercase small fw-bold text-white-50">Total Pengembalian</span>
                    <h2 class="display-6 fw-bold my-2"><?= $kembali_stat['total']; ?></h2>
                    <span class="small"><i class="fa-solid fa-rotate-left me-1"></i> Transaksi selesai</span>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
            </div>
        </div>
    <?php else: ?>
        <!-- Card Khusus Anggota: Buku Dipinjam Saya -->
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white shadow-sm border-0">
                <div class="card-body p-3">
                    <span class="text-uppercase small fw-bold text-white-50">Buku Dipinjam Saya</span>
                    <h2 class="display-6 fw-bold my-2"><?= $pinjam_saya['total']; ?></h2>
                    <span class="small"><i class="fa-solid fa-book-open me-1"></i> Sedang saya bawa</span>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
            </div>
        </div>

        <!-- Card Khusus Anggota: Total Riwayat Pinjam -->
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-dark shadow-sm border-0">
                <div class="card-body p-3">
                    <span class="text-uppercase small fw-bold text-dark-50">Total Pinjam Saya</span>
                    <h2 class="display-6 fw-bold my-2 text-dark"><?= $riwayat_saya['total']; ?></h2>
                    <span class="small text-dark-50"><i class="fa-solid fa-history me-1"></i> Seluruh riwayat pinjam</span>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
            </div>
        </div>

        <!-- Card Khusus Anggota: Jumlah Akumulasi Denda -->
        <div class="col-md-3">
            <div class="card stat-card bg-danger text-white shadow-sm border-0">
                <div class="card-body p-3">
                    <span class="text-uppercase small fw-bold text-white-50">Total Denda Saya</span>
                    <h2 class="display-6 fw-bold my-2">Rp <?= number_format($denda_saya, 0, ',', '.'); ?></h2>
                    <span class="small"><i class="fa-solid fa-receipt me-1"></i> Denda & keterlambatan</span>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- ========================================== -->
<!-- 2. DAFTAR KOLEKSI BUKU                     -->
<!-- ========================================== -->
<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-book text-primary me-2"></i>Daftar Koleksi Buku</h5>
        <?php if ($role === 'admin'): ?>
            <!-- Tombol Tambah Buku (Hanya muncul untuk Admin) -->
            <a href="buku/tambah.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Buku</a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>ISBN</th>
                        <th>Kategori</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Query untuk menampilkan data buku beserta nama kategori-nya dengan teknik JOIN
                    $query = mysqli_query($conn, "
                        SELECT b.*, k.nama_kategori 
                        FROM buku b 
                        LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori
                        ORDER BY b.id_buku DESC
                    ");
                    if (mysqli_num_rows($query) == 0):
                    ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data buku terdaftar.</td>
                        </tr>
                    <?php
                    else:
                        // Melakukan perulangan untuk menampilkan setiap baris data buku
                        while ($b = mysqli_fetch_array($query)) {
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($b['judul']); ?></td>
                                <td><?= htmlspecialchars($b['pengarang']); ?></td>
                                <td><?= htmlspecialchars($b['penerbit']); ?></td>
                                <td><?= $b['tahun']; ?></td>
                                <td><code class="text-secondary"><?= htmlspecialchars($b['isbn']); ?></code></td>
                                <td>
                                    <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1">
                                        <?= $b['nama_kategori'] ? htmlspecialchars($b['nama_kategori']) : 'Umum'; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($role === 'admin'): ?>
                                        <!-- Tombol edit & hapus jika role user adalah admin -->
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="buku/edit.php?id=<?= $b['id_buku']; ?>" class="btn btn-warning btn-sm text-dark"><i class="fa-solid fa-pen-to-square"></i></a>
                                            <a href="buku/hapus.php?id=<?= $b['id_buku']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')"><i class="fa-solid fa-trash"></i></a>
                                        </div>
                                    <?php else: ?>
                                        <!-- Tombol ajukan pinjam mandiri jika role user adalah anggota -->
                                        <a href="transaksi/pinjam_mandiri.php?id=<?= $b['id_buku']; ?>" class="btn btn-success btn-sm px-3" onclick="return confirm('Apakah Anda ingin meminjam buku ini?')">Pinjam</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                    <?php 
                        }
                    endif; 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 3. RIWAYAT TRANSAKSI                       -->
<!-- ========================================== -->
<div class="card shadow-sm border-0 mt-4 mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-receipt text-primary me-2"></i><?= ($role === 'admin') ? 'Riwayat Transaksi Peminjaman' : 'Riwayat Peminjaman Saya'; ?></h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-center">Status</th>
                        <th class="text-end px-4">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $where_clause = "";
                    // Jika bukan admin, batasi query hanya untuk menampilkan riwayat milik dirinya sendiri
                    if ($role !== 'admin') {
                        $where_clause = "WHERE p.id_anggota = '$id_anggota'";
                    }

                    // Query untuk menggabungkan tabel peminjaman, anggota, detail_pinjam, dan buku
                    $riwayat = mysqli_query($conn, "
                        SELECT
                            p.id_pinjam,
                            a.nama AS nama_anggota,
                            b.judul AS judul_buku,
                            p.tgl_pinjam,
                            dp.tgl_kembali,
                            IF(p.tanggal_dikembalikan IS NULL, 'Dipinjam', 'Dikembalikan') AS status_transaksi,
                            IFNULL(p.denda, 0) AS denda_selesai,
                            p.nominal_denda AS denda_rate
                        FROM peminjaman p
                        INNER JOIN anggota a ON p.id_anggota = a.id_anggota
                        INNER JOIN detail_pinjam dp ON p.id_pinjam = dp.id_pinjam
                        INNER JOIN buku b ON dp.id_buku = b.id_buku
                        $where_clause
                        ORDER BY p.id_pinjam DESC
                    ");

                    if (mysqli_num_rows($riwayat) == 0):
                    ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi peminjaman.</td>
                        </tr>
                    <?php
                    else:
                        // Melakukan perulangan untuk setiap baris riwayat peminjaman
                        while ($r = mysqli_fetch_array($riwayat)) {
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($r['nama_anggota']); ?></td>
                                <td><?= htmlspecialchars($r['judul_buku']); ?></td>
                                <td><?= date('d M Y', strtotime($r['tgl_pinjam'])); ?></td>
                                <td><?= date('d M Y', strtotime($r['tgl_kembali'])); ?></td>
                                <td class="text-center">
                                    <?php if ($r['status_transaksi'] == "Dipinjam"): ?>
                                        <!-- Badge status sedang dipinjam (transaksi berjalan) -->
                                        <span class='badge bg-warning text-dark px-3 py-1.5 rounded-pill'><i class="fa-solid fa-spinner fa-spin me-1"></i> Dipinjam</span>
                                    <?php else: ?>
                                        <!-- Badge status dikembalikan / selesai -->
                                        <span class='badge bg-success px-3 py-1.5 rounded-pill'><i class="fa-solid fa-circle-check me-1"></i> Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end px-4 fw-bold text-slate-700">
                                    <?php
                                    $denda_val = $r['denda_selesai'];
                                    
                                    // Jika buku belum dikembalikan, hitung denda berjalannya secara real-time di antarmuka
                                    if ($r['status_transaksi'] == "Dipinjam") {
                                        $today = date("Y-m-d");
                                        $selisih = (strtotime($today) - strtotime($r['tgl_kembali'])) / 86400;
                                        if ($selisih > 0) {
                                            $denda_val = floor($selisih) * $r['denda_rate'];
                                        }
                                    }
                                    
                                    // Tampilkan nominal denda dengan format mata uang rupiah
                                    if ($denda_val > 0) {
                                        echo "<span class='text-danger'>Rp " . number_format($denda_val, 0, ',', '.') . "</span>";
                                        if ($r['status_transaksi'] == "Dipinjam") {
                                            echo "<br><span class='small text-muted fw-normal' style='font-size: 0.7rem;'>(Berjalan)</span>";
                                        }
                                    } else {
                                        echo "<span class='text-success'>Rp 0</span>";
                                    }
                                    ?>
                                </td>
                            </tr>
                    <?php 
                        }
                    endif; 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Menyertakan file layout footer penutup tag HTML
include "layout/footer.php";
?>