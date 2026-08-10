<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mendapatkan data role dan ID Anggota dari session
$role = $_SESSION['role'];
$id_anggota = $_SESSION['id_anggota'];

// Jika pengguna bukan admin (yaitu anggota), batasi query agar hanya menampilkan riwayat transaksinya sendiri
$where_clause = "WHERE p.tanggal_dikembalikan IS NOT NULL";
if ($role !== 'admin') {
    $where_clause .= " AND p.id_anggota = '$id_anggota'";
}

// Menentukan judul halaman dinamis
$page_title = "Riwayat Transaksi - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4">
    <!-- Header Card Riwayat Transaksi -->
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Riwayat Transaksi Perpustakaan</h5>
        <a href="../dashboard.php" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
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
                        <th>Tgl Dikembalikan</th>
                        <th>Keterlambatan</th>
                        <th class="text-end px-4">Denda Dibayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Query mengambil seluruh riwayat transaksi pengembalian buku (tanggal_dikembalikan IS NOT NULL)
                    // Disesuaikan dengan status filter role ($where_clause)
                    $query = mysqli_query($conn, "
                        SELECT 
                            p.id_pinjam,
                            a.nama AS nama_anggota,
                            b.judul AS judul_buku,
                            p.tgl_pinjam,
                            dp.tgl_kembali,
                            p.tanggal_dikembalikan,
                            p.terlambat,
                            p.denda
                        FROM peminjaman p
                        INNER JOIN anggota a ON p.id_anggota = a.id_anggota
                        INNER JOIN detail_pinjam dp ON p.id_pinjam = dp.id_pinjam
                        INNER JOIN buku b ON dp.id_buku = b.id_buku
                        $where_clause
                        ORDER BY p.tanggal_dikembalikan DESC, p.id_pinjam DESC
                    ");

                    if (mysqli_num_rows($query) == 0):
                    ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat transaksi pengembalian.</td>
                        </tr>
                    <?php
                    else:
                        // Perulangan menampilkan riwayat baris demi baris
                        while ($r = mysqli_fetch_array($query)) {
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($r['nama_anggota']); ?></td>
                                <td><?= htmlspecialchars($r['judul_buku']); ?></td>
                                <td><?= date('d M Y', strtotime($r['tgl_pinjam'])); ?></td>
                                <td><?= date('d M Y', strtotime($r['tgl_kembali'])); ?></td>
                                <td><?= date('d M Y', strtotime($r['tanggal_dikembalikan'])); ?></td>
                                <td>
                                    <!-- Menampilkan badge merah jika ada hari keterlambatan, hijau jika tepat waktu -->
                                    <?php if ($r['terlambat'] > 0): ?>
                                        <span class="badge bg-danger"><?= $r['terlambat']; ?> Hari</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Tepat Waktu</span>
                                    <?php endif; ?>
                                </td>
                                <!-- Menampilkan nominal denda yang telah dibayar -->
                                <td class="text-end px-4 fw-bold">
                                    <?php if ($r['denda'] > 0): ?>
                                        <span class="text-danger">Rp <?= number_format($r['denda'], 0, ',', '.'); ?></span>
                                    <?php else: ?>
                                        <span class="text-success">Rp 0</span>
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

<?php
// Menyertakan layout footer
include "../layout/footer.php";
?>