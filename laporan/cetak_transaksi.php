<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil parameter tgl_mulai dan tgl_selesai dari URL parameter GET
$tgl_mulai = isset($_GET['tgl_mulai']) ? mysqli_real_escape_string($conn, $_GET['tgl_mulai']) : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? mysqli_real_escape_string($conn, $_GET['tgl_selesai']) : '';

$where_clause = "";
$filter_info = "Semua Rentang Waktu";

// Menyusun klausul WHERE dinamis berdasarkan filter rentang tanggal peminjaman
if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
    $where_clause = "WHERE p.tgl_pinjam BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
    $filter_info = date('d M Y', strtotime($tgl_mulai)) . " s/d " . date('d M Y', strtotime($tgl_selesai));
} elseif (!empty($tgl_mulai)) {
    $where_clause = "WHERE p.tgl_pinjam >= '$tgl_mulai'";
    $filter_info = "Mulai dari " . date('d M Y', strtotime($tgl_mulai));
} elseif (!empty($tgl_selesai)) {
    $where_clause = "WHERE p.tgl_pinjam <= '$tgl_selesai'";
    $filter_info = "Sampai dengan " . date('d M Y', strtotime($tgl_selesai));
}

// Query mengambil data transaksi peminjaman lengkap (dari tabel peminjaman langsung)
$query = mysqli_query($conn, "
    SELECT 
        p.id_pinjam,
        a.nama AS nama_anggota,
        b.judul AS judul_buku,
        p.tgl_pinjam,
        p.lama_pinjam,
        p.nominal_denda AS denda_rate,
        dp.tgl_kembali,
        p.tanggal_dikembalikan,
        IF(p.tanggal_dikembalikan IS NULL, 'Dipinjam', 'Dikembalikan') AS status_transaksi,
        IFNULL(p.terlambat, 0) AS hari_terlambat,
        IFNULL(p.denda, 0) AS denda_dibayar
    FROM peminjaman p
    INNER JOIN anggota a ON p.id_anggota = a.id_anggota
    INNER JOIN detail_pinjam dp ON p.id_pinjam = dp.id_pinjam
    INNER JOIN buku b ON dp.id_buku = b.id_buku
    $where_clause
    ORDER BY p.id_pinjam DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi Peminjaman - Smart Library</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #ffffff;
            color: #000000;
            padding: 30px;
        }
        .header-print {
            border-bottom: 3px double #000;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .table-print th {
            background-color: #f8f9fa !important;
            color: #000 !important;
            border-color: #000 !important;
        }
        .table-print td {
            border-color: #000 !important;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<!-- Memanggil window.print() otomatis setelah dokumen termuat sepenuhnya -->
<body onload="window.print();">

    <div class="container-fluid">
        <!-- Kop Surat Laporan Transaksi -->
        <div class="header-print text-center">
            <h2 class="fw-bold mb-0">PERPUSTAKAAN SMART LIBRARY</h2>
            <h4 class="fw-bold mt-4 text-uppercase">Laporan Transaksi Peminjaman Buku</h4>
            <p class="small text-muted mb-0">Periode: <?= $filter_info; ?> &bull; Dicetak: <?= date('d M Y H:i:s'); ?></p>
        </div>

        <!-- Tombol Aksi Manual (no-print) -->
        <div class="mb-3 text-end no-print">
            <button onclick="window.print();" class="btn btn-primary btn-sm">Cetak Halaman</button>
            <button onclick="window.close();" class="btn btn-secondary btn-sm">Tutup</button>
        </div>

        <!-- Tabel Riwayat Data Transaksi -->
        <table class="table table-bordered table-striped table-print align-middle">
            <thead>
                <tr class="text-center">
                    <th width="50">No</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Keterlambatan</th>
                    <th class="text-end">Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total_seluruh_denda = 0; // Akumulator jumlah seluruh denda dalam laporan
                if(mysqli_num_rows($query) == 0):
                ?>
                    <tr>
                        <td colspan="9" class="text-center py-3 text-muted">Belum ada transaksi peminjaman pada periode ini.</td>
                    </tr>
                <?php
                else:
                    while($d = mysqli_fetch_array($query)) {
                        $denda_val = $d['denda_dibayar'];
                        
                        // Jika status masih "Dipinjam", hitung perkiraan denda berjalannya secara real-time sampai hari ini
                        if ($d['status_transaksi'] == "Dipinjam") {
                            $today = date("Y-m-d");
                            $selisih = (strtotime($today) - strtotime($d['tgl_kembali'])) / 86400;
                            if ($selisih > 0) {
                                $denda_val = floor($selisih) * $d['denda_rate'];
                            }
                        }
                        // Tambahkan nilai ke total denda
                        $total_seluruh_denda += $denda_val;
                ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($d['nama_anggota']); ?></td>
                            <td><?= htmlspecialchars($d['judul_buku']); ?></td>
                            <td class="text-center"><?= date('d-m-Y', strtotime($d['tgl_pinjam'])); ?></td>
                            <td class="text-center"><?= date('d-m-Y', strtotime($d['tgl_kembali'])); ?></td>
                            <td class="text-center"><?= $d['tanggal_dikembalikan'] ? date('d-m-Y', strtotime($d['tanggal_dikembalikan'])) : '-'; ?></td>
                            <td class="text-center">
                                <?= $d['status_transaksi']; ?>
                            </td>
                            <td class="text-center">
                                <?php
                                // Menampilkan durasi keterlambatan secara adaptif
                                if ($d['status_transaksi'] == "Dipinjam") {
                                    $today = date("Y-m-d");
                                    $selisih = (strtotime($today) - strtotime($d['tgl_kembali'])) / 86400;
                                    if ($selisih > 0) {
                                        echo floor($selisih) . " Hari (Berjalan)";
                                    } else {
                                        echo "Tepat Waktu";
                                    }
                                } else {
                                    if ($d['hari_terlambat'] > 0) {
                                        echo $d['hari_terlambat'] . " Hari";
                                    } else {
                                        echo "Tepat Waktu";
                                    }
                                }
                                ?>
                            </td>
                            <td class="text-end px-3 font-monospace">
                                Rp <?= number_format($denda_val, 0, ',', '.'); ?>
                            </td>
                        </tr>
                <?php 
                    }
                ?>
                    <!-- Baris total akumulasi rekap denda -->
                    <tr class="fw-bold bg-light">
                        <td colspan="8" class="text-end px-4">TOTAL KESELURUHAN DENDA :</td>
                        <td class="text-end px-3 text-danger font-monospace">Rp <?= number_format($total_seluruh_denda, 0, ',', '.'); ?></td>
                    </tr>
                <?php
                endif; 
                ?>
            </tbody>
        </table>

        <!-- Kolom Tanda Tangan Laporan Resmi -->
        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p class="mb-5">Mengetahui,<br>Kepala Perpustakaan</p>
                <p class="fw-bold mb-0">_______________________</p>
                <p class="text-muted small">NIP. Admin Smart Library</p>
            </div>
        </div>
    </div>

</body>
</html>
