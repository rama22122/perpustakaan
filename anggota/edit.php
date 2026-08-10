<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil ID Anggota dari parameter GET URL dan mengamankannya
$id = mysqli_real_escape_string($conn, $_GET['id']);
// Query mengambil data anggota dari database berdasarkan ID untuk diisi ke form
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota='$id'"));

// Jika data tidak ditemukan, alihkan kembali ke halaman list
if (!$data) {
    header("Location: index.php");
    exit;
}

// Memeriksa jika tombol submit form dengan name='update' sudah dikirim
if(isset($_POST['update'])){
    // Membersihkan dan mengamankan input data teks baru
    $kode = mysqli_real_escape_string($conn, $_POST['kode']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jk = mysqli_real_escape_string($conn, $_POST['jk']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $hp = mysqli_real_escape_string($conn, $_POST['hp']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Query untuk memperbarui data anggota di tabel anggota
    $update = mysqli_query($conn, "
        UPDATE anggota SET
            kode_anggota='$kode',
            nama='$nama',
            jenis_kelamin='$jk',
            alamat='$alamat',
            no_hp='$hp',
            email='$email'
        WHERE id_anggota='$id'
    ");

    // Jika proses update berhasil
    if ($update) {
        // Lakukan sinkronisasi nama ke tabel akun user (admin) yang terhubung dengan id_anggota ini
        mysqli_query($conn, "UPDATE admin SET nama='$nama' WHERE id_anggota='$id'");
        
        // Tampilkan notifikasi alert sukses dan redirect ke index.php
        echo "<script>
            alert('Data Anggota Berhasil Diupdate');
            window.location='index.php';
        </script>";
    } else {
        // Tampilkan notifikasi alert gagal beserta error MySQL
        echo "<script>
            alert('Gagal mengupdate anggota! " . mysqli_error($conn) . "');
        </script>";
    }
}

// Menentukan judul halaman dinamis
$page_title = "Edit Anggota - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Edit Anggota -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Data Anggota</h5>
    </div>
    <div class="card-body">
        <!-- Form edit data anggota dengan method POST -->
        <form method="POST">
            <!-- Kode Anggota -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Anggota</label>
                <input type="text" name="kode" class="form-control" value="<?= htmlspecialchars($data['kode_anggota']); ?>" required>
            </div>

            <!-- Nama Lengkap -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']); ?>" required>
            </div>

            <!-- Pilihan Jenis Kelamin (selected otomatis berdasarkan data lama) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Kelamin</label>
                <select name="jk" class="form-select" required>
                    <option value="Laki-laki" <?= ($data['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                    <option value="Perempuan" <?= ($data['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                </select>
            </div>

            <!-- Alamat Lengkap -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($data['alamat']); ?></textarea>
            </div>

            <!-- Nomor HP -->
            <div class="mb-3">
                <label class="form-label fw-semibold">No HP</label>
                <input type="text" name="hp" class="form-control" value="<?= htmlspecialchars($data['no_hp']); ?>" required>
            </div>

            <!-- Alamat Email -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']); ?>" required>
            </div>

            <!-- Tombol Aksi Simpan & Kembali -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" name="update" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php
// Menyertakan layout footer
include "../layout/footer.php";
?>