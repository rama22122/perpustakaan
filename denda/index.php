<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi halaman ini hanya boleh diakses oleh Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Menentukan judul halaman dinamis
$page_title = "Kelola Denda - Smart Library";
// Menyertakan layout header
include "../layout/header.php";

// Query mengambil semua baris konfigurasi denda diurutkan berdasarkan nominal terkecil ke terbesar
$query = mysqli_query($conn, "SELECT * FROM denda ORDER BY nominal ASC");
?>

<div class="card shadow-sm border-0 mb-4">
    <!-- Header Card Kelola Denda -->
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-circle-dollar-to-slot text-primary me-2"></i>Daftar Konfigurasi Nominal Denda</h5>
        <a href="tambah.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Nominal Denda</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="80" class="px-4">No</th>
                        <th>Nominal Denda (Per Hari)</th>
                        <th width="200" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Memeriksa jika data denda kosong di database
                    if(mysqli_num_rows($query) == 0):
                    ?>
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Belum ada konfigurasi denda.</td>
                        </tr>
                    <?php
                    else:
                        // Perulangan untuk memetakan database ke dalam tabel baris demi baris
                        while($d = mysqli_fetch_array($query)) {
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <!-- Menampilkan nominal denda diformat ke mata uang rupiah (contoh: Rp 2.000) -->
                                <td class="fw-semibold text-danger">Rp <?= number_format($d['nominal'], 0, ',', '.'); ?></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Tombol Edit Data Denda -->
                                        <a href="edit.php?id=<?= $d['id_denda']; ?>" class="btn btn-warning btn-sm text-dark"><i class="fa-solid fa-pen-to-square me-1"></i> Edit</a>
                                        <!-- Tombol Hapus Data Denda dengan konfirmasi alert -->
                                        <a href="hapus.php?id=<?= $d['id_denda']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus nominal denda ini? Semua peminjaman yang merujuk denda ini akan di-set menjadi NULL.')"><i class="fa-solid fa-trash me-1"></i> Hapus</a>
                                    </div>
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
