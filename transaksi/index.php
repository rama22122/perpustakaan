<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Menentukan judul halaman dinamis
$page_title = "Kelola Peminjaman Buku - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-receipt text-primary me-2"></i>Kelola Peminjaman Buku</h5>
    <a href="peminjaman.php" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Transaksi Peminjaman Baru</a>
</div>

<!-- Card Daftar Peminjaman Aktif -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-hourglass-half me-1 text-warning"></i> Buku Sedang Dipinjam</h6>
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
                        <th>Lama Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-end">Denda Berjalan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Query mengambil data peminjaman yang BELUM dikembalikan (tanggal_dikembalikan IS NULL)
                    $active_query = mysqli_query($conn, "
                        SELECT 
                            p.id_pinjam,
                            a.nama AS nama_anggota,
                            b.judul AS judul_buku,
                            p.tgl_pinjam,
                            p.lama_pinjam,
                            p.nominal_denda AS denda_rate,
                            dp.tgl_kembali
                        FROM peminjaman p
                        INNER JOIN anggota a ON p.id_anggota = a.id_anggota
                        INNER JOIN detail_pinjam dp ON p.id_pinjam = dp.id_pinjam
                        INNER JOIN buku b ON dp.id_buku = b.id_buku
                        WHERE p.tanggal_dikembalikan IS NULL
                        ORDER BY p.id_pinjam DESC
                    ");

                    if (mysqli_num_rows($active_query) == 0):
                    ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada transaksi peminjaman aktif.</td>
                        </tr>
                    <?php
                    else:
                        while ($r = mysqli_fetch_array($active_query)) {
                            $today = date("Y-m-d");
                            // Menghitung denda berjalan secara dinamis di antarmuka (denda dari hari ini jika terlambat)
                            $selisih = (strtotime($today) - strtotime($r['tgl_kembali'])) / 86400;
                            $denda_val = 0;
                            if ($selisih > 0) {
                                $denda_val = floor($selisih) * $r['denda_rate'];
                            }
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($r['nama_anggota']); ?></td>
                                <td><?= htmlspecialchars($r['judul_buku']); ?></td>
                                <td><?= date('d M Y', strtotime($r['tgl_pinjam'])); ?></td>
                                <td><?= $r['lama_pinjam']; ?> Hari</td>
                                <td>
                                    <!-- Beri warna merah jika sudah melewati tanggal jatuh tempo -->
                                    <span class="<?= ($selisih > 0) ? 'text-danger fw-bold' : ''; ?>">
                                        <?= date('d M Y', strtotime($r['tgl_kembali'])); ?>
                                    </span>
                                </td>
                                <td class="text-end fw-bold px-3">
                                    <?php if ($denda_val > 0): ?>
                                        <span class="text-danger">Rp <?= number_format($denda_val, 0, ',', '.'); ?></span>
                                    <?php else: ?>
                                        <span class="text-success">Rp 0</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <!-- Form untuk tombol aksi Pengembalian (Mengirimkan id_pinjam lewat POST ke pengembalian.php) -->
                                    <form action="pengembalian.php" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin memproses pengembalian buku ini?')">
                                        <input type="hidden" name="id_pinjam" value="<?= $r['id_pinjam']; ?>">
                                        <button type="submit" name="kembalikan" class="btn btn-success btn-sm px-3">
                                            <i class="fa-solid fa-rotate-left me-1"></i> Kembalikan
                                        </button>
                                    </form>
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
