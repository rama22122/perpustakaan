<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi halaman ini hanya boleh diakses oleh Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Menentukan judul halaman dinamis
$page_title = "Kelola Kategori Buku - Smart Library";
include "../layout/header.php";

// Logika Pencarian Kategori Buku
$cari = "";
if(isset($_GET['cari'])){
    // Mengamankan input string pencarian dari ancaman SQL Injection
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    // Query mencari nama kategori yang mirip/mengandung kata kunci pencarian
    $query = mysqli_query($conn, "SELECT * FROM kategori_buku WHERE nama_kategori LIKE '%$cari%' ORDER BY nama_kategori ASC");
} else {
    // Query default menampilkan semua kategori buku terurut abjad A-Z
    $query = mysqli_query($conn, "SELECT * FROM kategori_buku ORDER BY nama_kategori ASC");
}
?>

<div class="card shadow-sm border-0 mb-4">
    <!-- Header Card Kelola Kategori -->
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-tags text-primary me-2"></i>Daftar Kategori Buku</h5>
        <a href="tambah.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Kategori</a>
    </div>
    <div class="card-body">
        <!-- Form Filter / Cari Kategori Buku menggunakan method GET -->
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="cari" class="form-control" placeholder="Cari kategori buku..." value="<?= htmlspecialchars($cari); ?>">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass me-1"></i> Cari</button>
                <!-- Menampilkan tombol reset jika sedang melakukan pencarian -->
                <?php if ($cari !== ""): ?>
                    <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-rotate-left"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="80" class="px-4">No</th>
                        <th>Nama Kategori</th>
                        <th width="200" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Memeriksa jika data kategori kosong di database
                    if(mysqli_num_rows($query) == 0):
                    ?>
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Belum ada kategori buku terdaftar.</td>
                        </tr>
                    <?php
                    else:
                        // Melakukan perulangan data baris demi baris dari database
                        while($d = mysqli_fetch_array($query)) {
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($d['nama_kategori']); ?></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Tombol Edit Data (Mengirimkan id_kategori via query string GET) -->
                                        <a href="edit.php?id=<?= $d['id_kategori']; ?>" class="btn btn-warning btn-sm text-dark"><i class="fa-solid fa-pen-to-square me-1"></i> Edit</a>
                                        <!-- Tombol Hapus Data dengan konfirmasi -->
                                        <a href="hapus.php?id=<?= $d['id_kategori']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua buku dalam kategori ini akan di-set menjadi Tanpa Kategori.')"><i class="fa-solid fa-trash me-1"></i> Hapus</a>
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
// Menyertakan tag penutup HTML footer
include "../layout/footer.php";
?>
