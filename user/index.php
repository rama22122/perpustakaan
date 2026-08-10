<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi halaman ini hanya boleh diakses oleh Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Menentukan judul halaman dinamis
$page_title = "Kelola User - Smart Library";
// Menyertakan layout header
include "../layout/header.php";

// Logika Pencarian User Sistem
$cari = "";
if(isset($_GET['cari'])){
    // Membersihkan string input pencarian dari SQL Injection
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    // Query mengambil data user (admin) JOIN nama anggota jika terhubung, difilter kata kunci
    $query = mysqli_query($conn, "
        SELECT u.*, a.nama AS nama_anggota 
        FROM admin u 
        LEFT JOIN anggota a ON u.id_anggota = a.id_anggota 
        WHERE u.nama LIKE '%$cari%' OR u.username LIKE '%$cari%'
        ORDER BY u.id_user ASC
    ");
} else {
    // Query default jika tidak sedang mencari: ambil semua user diurutkan dari id_user terkecil
    $query = mysqli_query($conn, "
        SELECT u.*, a.nama AS nama_anggota 
        FROM admin u 
        LEFT JOIN anggota a ON u.id_anggota = a.id_anggota 
        ORDER BY u.id_user ASC
    ");
}
?>

<div class="card shadow-sm border-0 mb-4">
    <!-- Header Card Kelola User -->
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-user-gear text-primary me-2"></i>Daftar User Sistem</h5>
        <a href="tambah.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah User</a>
    </div>
    <div class="card-body">
        <!-- Form pencarian data user dengan method GET -->
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="cari" class="form-control" placeholder="Cari user (nama/username)..." value="<?= htmlspecialchars($cari); ?>">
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
                        <th>ID User</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Terhubung Anggota</th>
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
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada user terdaftar.</td>
                        </tr>
                    <?php
                    else:
                        // Perulangan menampilkan setiap baris user
                        while($d = mysqli_fetch_array($query)) {
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td><code class="text-secondary"><?= htmlspecialchars($d['id_user']); ?></code></td>
                                <td class="fw-semibold"><?= htmlspecialchars($d['nama']); ?></td>
                                <td><?= htmlspecialchars($d['username']); ?></td>
                                <td>
                                    <!-- Menampilkan badge warna merah untuk admin, warna hijau untuk user (anggota) -->
                                    <span class="badge bg-<?= $d['role'] === 'admin' ? 'danger' : 'success'; ?> px-2.5 py-1.5 rounded-pill">
                                        <?= ucfirst($d['role']); ?>
                                    </span>
                                </td>
                                <td><?= $d['nama_anggota'] ? htmlspecialchars($d['nama_anggota']) : '<span class="text-muted small">Tidak Terhubung</span>'; ?></td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Tombol Edit User -->
                                        <a href="edit.php?id=<?= $d['id_user']; ?>" class="btn btn-warning btn-sm text-dark"><i class="fa-solid fa-pen-to-square me-1"></i> Edit</a>
                                        
                                        <!-- Validasi pencegahan hapus akun sendiri yang sedang login (Self-Delete Prevention) -->
                                        <?php if ($d['id_user'] !== $_SESSION['id_user']): ?>
                                            <!-- Tombol Hapus aktif jika bukan akun yang sedang login -->
                                            <a href="hapus.php?id=<?= $d['id_user']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')"><i class="fa-solid fa-trash me-1"></i> Hapus</a>
                                        <?php else: ?>
                                            <!-- Tombol Hapus dinonaktifkan (disabled) jika akun sedang dipakai login -->
                                            <button class="btn btn-secondary btn-sm" disabled><i class="fa-solid fa-trash me-1"></i> Hapus</button>
                                        <?php endif; ?>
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
