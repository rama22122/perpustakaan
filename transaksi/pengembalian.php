<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";


// Logika Proses POST Pengembalian Buku
if (isset($_POST['kembalikan'])) {
    // Mengamankan parameter ID Peminjaman dari form
    $id_pinjam = mysqli_real_escape_string($conn, $_POST['id_pinjam']);
    // Menentukan tanggal hari ini sebagai tanggal pengembalian
    $tanggal_sekarang = date("Y-m-d");

    // Mengambil data peminjaman beserta tanggal jatuh tempo dari detail_pinjam (pastikan belum dikembalikan)
    $q = mysqli_query($conn, "
        SELECT p.*, dp.tgl_kembali 
        FROM peminjaman p 
        JOIN detail_pinjam dp ON p.id_pinjam = dp.id_pinjam 
        WHERE p.id_pinjam='$id_pinjam' AND p.tanggal_dikembalikan IS NULL
    ");
    $data = mysqli_fetch_array($q);

    if ($data) {
        $jatuh_tempo = $data['tgl_kembali'];
        $denda_per_hari = $data['nominal_denda'];

        // Menghitung selisih hari antara tanggal pengembalian dengan tanggal jatuh tempo
        $selisih = (strtotime($tanggal_sekarang) - strtotime($jatuh_tempo)) / 86400;
        // Jika selisih hari minus (kembali sebelum jatuh tempo), terlambat di-set 0. Jika plus, dibulatkan ke bawah (floor)
        $terlambat = ($selisih < 0) ? 0 : floor($selisih);
        // Menghitung akumulasi denda (hari terlambat dikali tarif denda)
        $total_denda = $terlambat * $denda_per_hari;

        // Memperbarui data peminjaman dengan informasi pengembalian
        $insert = mysqli_query($conn, "
            UPDATE peminjaman 
            SET tanggal_dikembalikan = '$tanggal_sekarang', 
                terlambat = '$terlambat', 
                denda = '$total_denda' 
            WHERE id_pinjam = '$id_pinjam'
        ");

        if ($insert) {
            // Jika sukses, tampilkan detail denda dan arahkan ke daftar pengembalian (halaman ini)
            echo "<script>
            alert('Buku berhasil dikembalikan! Terlambat: $terlambat hari, Denda: Rp " . number_format($total_denda, 0, ',', '.') . "');
            window.location='pengembalian.php';
            </script>";
        } else {
            // Tampilkan alert gagal jika proses simpan bermasalah
            echo "<script>
            alert('Gagal memproses pengembalian buku!');
            window.location='index.php';
            </script>";
        }
    } else {
        echo "<script>
        alert('Data transaksi peminjaman aktif tidak ditemukan!');
        window.location='index.php';
        </script>";
    }
    exit;
}

// Menentukan judul halaman dinamis
$page_title = "Kelola Pengembalian Buku - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-rotate-left text-success me-2"></i>Kelola Pengembalian Buku</h5>
    <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-hourglass-half me-1"></i> Lihat Buku Sedang Dipinjam</a>
</div>

<!-- Card Riwayat Pengembalian -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-circle-check me-1 text-success"></i> Riwayat Pengembalian Buku</h6>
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
                    // Query mengambil peminjaman yang SUDAH tercatat di tabel pengembalian (INNER JOIN pengembalian)
                    $history_query = mysqli_query($conn, "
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
                        WHERE p.tanggal_dikembalikan IS NOT NULL
                        ORDER BY p.tanggal_dikembalikan DESC, p.id_pinjam DESC
                    ");

                    if (mysqli_num_rows($history_query) == 0):
                    ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat transaksi pengembalian.</td>
                        </tr>
                    <?php
                    else:
                        while ($r = mysqli_fetch_array($history_query)) {
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($r['nama_anggota']); ?></td>
                                <td><?= htmlspecialchars($r['judul_buku']); ?></td>
                                <td><?= date('d M Y', strtotime($r['tgl_pinjam'])); ?></td>
                                <td><?= date('d M Y', strtotime($r['tgl_kembali'])); ?></td>
                                <td><?= date('d M Y', strtotime($r['tanggal_dikembalikan'])); ?></td>
                                <td>
                                    <!-- Badge info terlambat (Merah jika telat, hijau jika tepat waktu) -->
                                    <?php if ($r['terlambat'] > 0): ?>
                                        <span class="badge bg-danger"><?= $r['terlambat']; ?> Hari</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Tepat Waktu</span>
                                    <?php endif; ?>
                                </td>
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