<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Menyertakan koneksi database
include "../config/koneksi.php";

// Logika Pencarian Buku
$cari = "";
if(isset($_GET['cari'])){
    // Membersihkan input string pencarian agar aman dari SQL Injection
    $cari = $conn->real_escape_string($_GET['cari']);
    // Query mencari buku berdasarkan judul, pengarang, penerbit, atau ISBN yang mirip
    $query = $conn->query("
        SELECT b.*, k.nama_kategori 
        FROM buku b
        LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori
        WHERE b.judul LIKE '%$cari%'
        OR b.pengarang LIKE '%$cari%'
        OR b.penerbit LIKE '%$cari%'
        OR b.isbn LIKE '%$cari%'
        ORDER BY b.id_buku DESC
    ");
}else{
    // Jika tidak ada pencarian, ambil seluruh data buku dengan LEFT JOIN kategori_buku
    $query = $conn->query("
        SELECT b.*, k.nama_kategori 
        FROM buku b
        LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori
        ORDER BY b.id_buku DESC
    ");
}

// Menentukan judul halaman dinamis berdasarkan level akses pengguna
$page_title = ($_SESSION['role'] === 'admin') ? "Kelola Buku - Smart Library" : "Daftar Koleksi Buku - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4">
    <!-- Header Card dengan teks dinamis tergantung Level Login -->
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-book text-primary me-2"></i><?= ($_SESSION['role'] === 'admin') ? 'Daftar Buku' : 'Koleksi Buku'; ?></h5>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <!-- Hanya Admin yang dapat melihat tombol tambah data buku -->
            <a href="tambah.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> Tambah Buku</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <!-- Form pencarian buku menggunakan method GET -->
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="cari" class="form-control" placeholder="Cari buku (judul/pengarang/penerbit/isbn)..." value="<?= htmlspecialchars($cari); ?>">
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
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>ISBN</th>
                        <th>Kategori</th>
                        <th>Tgl Input</th>
                        <th>Hal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Memeriksa jika data pencarian/data database kosong
                    if($query->num_rows == 0):
                    ?>
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">Belum ada buku terdaftar.</td>
                        </tr>
                    <?php
                    else:
                        // Melakukan perulangan untuk mencetak record data buku
                        while($d = $query->fetch_array()) {
                    ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($d['judul']); ?></td>
                                <td><?= htmlspecialchars($d['pengarang']); ?></td>
                                <td><?= htmlspecialchars($d['penerbit']); ?></td>
                                <td><?= htmlspecialchars($d['tahun']); ?></td>
                                <td><code class="text-secondary"><?= htmlspecialchars($d['isbn']); ?></code></td>
                                <td>
                                    <!-- Menampilkan badge nama kategori (jika kosong default: Umum) -->
                                    <span class="badge bg-light text-primary border px-2 py-1">
                                        <?= $d['nama_kategori'] ? htmlspecialchars($d['nama_kategori']) : 'Umum'; ?>
                                    </span>
                                </td>
                                <td><?= $d['tgl_input'] ? date('d-m-Y', strtotime($d['tgl_input'])) : '-'; ?></td>
                                <td><?= $d['jml_halaman']; ?></td>
                                <td class="text-center">
                                    <?php if ($_SESSION['role'] === 'admin'): ?>
                                        <!-- Jika Admin: tampilkan tombol Edit dan Hapus -->
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="edit.php?id=<?= $d['id_buku']; ?>" class="btn btn-warning btn-sm text-dark"><i class="fa-solid fa-pen-to-square"></i></a>
                                            <a href="hapus.php?id=<?= $d['id_buku']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data buku ini?')"><i class="fa-solid fa-trash"></i></a>
                                        </div>
                                    <?php else: ?>
                                        <!-- Jika Anggota: tampilkan tombol Pinjam Buku Mandiri -->
                                        <a href="../transaksi/pinjam_mandiri.php?id=<?= $d['id_buku']; ?>" class="btn btn-success btn-sm px-3" onclick="return confirm('Apakah Anda ingin meminjam buku ini?')">Pinjam</a>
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