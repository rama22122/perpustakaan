<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Query mengambil seluruh data anggota diurutkan berdasarkan kode anggota
$query = mysqli_query($conn, "SELECT * FROM anggota ORDER BY kode_anggota ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Anggota - Smart Library</title>
    <!-- Bootstrap 5 CSS: Untuk styling layout dokumen cetak -->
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
        /* Kop surat double line border */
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
        /* Menggunakan @media print untuk menyembunyikan tombol kontrol saat cetak PDF/kertas berlangsung */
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
<!-- Memicu dialog pencetakan browser secara otomatis setelah halaman selesai dimuat -->
<body onload="window.print();">

    <div class="container-fluid">
        <!-- Kop Surat Laporan -->
        <div class="header-print text-center">
            <h2 class="fw-bold mb-0">PERPUSTAKAAN SMART LIBRARY</h2>
            <h4 class="fw-bold mt-4 text-uppercase">Laporan Data Anggota Perpustakaan</h4>
            <p class="small text-muted mb-0">Dicetak pada tanggal: <?= date('d M Y H:i:s'); ?></p>
        </div>

        <!-- Tombol Aksi Manual (Disembunyikan saat dicetak berkat kelas .no-print) -->
        <div class="mb-3 text-end no-print">
            <button onclick="window.print();" class="btn btn-primary btn-sm"><i class="fa-solid fa-print"></i> Cetak Halaman</button>
            <button onclick="window.close();" class="btn btn-secondary btn-sm">Tutup</button>
        </div>

        <!-- Tabel Laporan Data Anggota -->
        <table class="table table-bordered table-striped table-print align-middle">
            <thead>
                <tr class="text-center">
                    <th width="50">No</th>
                    <th>Kode Anggota</th>
                    <th>Nama Lengkap</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if(mysqli_num_rows($query) == 0):
                ?>
                    <tr>
                        <td colspan="7" class="text-center py-3 text-muted">Belum ada data anggota.</td>
                    </tr>
                <?php
                else:
                    // Perulangan mencetak data anggota
                    while($d = mysqli_fetch_array($query)) {
                ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><code><?= htmlspecialchars($d['kode_anggota']); ?></code></td>
                            <td class="fw-semibold"><?= htmlspecialchars($d['nama']); ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['jenis_kelamin']); ?></td>
                            <td><?= htmlspecialchars($d['alamat']); ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['no_hp']); ?></td>
                            <td><?= htmlspecialchars($d['email']); ?></td>
                        </tr>
                <?php 
                    }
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
