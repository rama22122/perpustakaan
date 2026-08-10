<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi halaman ini hanya boleh diakses oleh Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Logika Pencarian Anggota Perpustakaan
$cari = "";
if(isset($_GET['cari'])){
    // Membersihkan string pencarian dari SQL Injection
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    // Query mencari anggota berdasarkan kode_anggota, nama, atau alamat yang mengandung kata kunci
    $query = mysqli_query($conn,"SELECT * FROM anggota
    WHERE kode_anggota LIKE '%$cari%'
    OR nama LIKE '%$cari%'
    OR alamat LIKE '%$cari%'
    ORDER BY kode_anggota ASC");
}else{
    // Query default jika tidak ada pencarian: ambil semua anggota diurutkan dari kode anggota terkecil
    $query = mysqli_query($conn,"SELECT * FROM anggota ORDER BY kode_anggota ASC");
}

// Menentukan judul halaman dinamis
$page_title = "Kelola Anggota - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4">
    <!-- Header Card Kelola Anggota -->
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-users text-primary me-2"></i>Daftar Anggota Perpustakaan</h5>
        <a href="tambah.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Anggota</a>
    </div>
    <div class="card-body">
        <!-- Form pencarian data anggota dengan method GET -->
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="cari" class="form-control" placeholder="Cari anggota (nama/kode/alamat)..." value="<?= htmlspecialchars($cari); ?>">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass me-1"></i> Cari</button>
                <?php if ($cari !== ""): ?>
                    <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-rotate-left"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">No</th>
                        <th>Kode Anggota</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Email</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Memeriksa jika query tidak menghasilkan baris data
                    if(mysqli_num_rows($query) == 0):
                    ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada anggota terdaftar.</td>
                        </tr>
                    <?php
                    else:
                        // Perulangan untuk memetakan database ke dalam tabel baris demi baris
                        while($d = mysqli_fetch_array($query)) {
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td><code class="text-secondary"><?= htmlspecialchars($d['kode_anggota']); ?></code></td>
                                <td class="fw-semibold"><?= htmlspecialchars($d['nama']); ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <?= htmlspecialchars($d['jenis_kelamin']); ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($d['alamat']); ?></td>
                                <td><?= htmlspecialchars($d['no_hp']); ?></td>
                                <td><a href="mailto:<?= htmlspecialchars($d['email']); ?>" class="text-decoration-none text-slate-700"><?= htmlspecialchars($d['email']); ?></a></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Tombol Edit Data Anggota -->
                                        <a href="edit.php?id=<?= $d['id_anggota']; ?>" class="btn btn-warning btn-sm text-dark"><i class="fa-solid fa-pen-to-square me-1"></i> Edit</a>
                                        <!-- Tombol Hapus Data Anggota dengan konfirmasi cascading delete -->
                                        <a href="hapus.php?id=<?= $d['id_anggota']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data anggota ini? Akun user dan transaksi yang terhubung akan ikut terhapus.')"><i class="fa-solid fa-trash me-1"></i> Hapus</a>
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