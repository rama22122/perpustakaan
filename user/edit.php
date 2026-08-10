<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil ID User yang akan diedit dari parameter GET URL
$id = mysqli_real_escape_string($conn, $_GET['id']);
// Query mengambil data user lama berdasarkan ID untuk ditampilkan di form
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM admin WHERE id_user='$id'"));

// Jika data tidak ditemukan, alihkan kembali ke halaman index
if(!$data) {
    header("Location: index.php");
    exit;
}

// Memeriksa jika tombol 'update' (submit form) sudah dikirim
if(isset($_POST['update'])){
    // Membersihkan dan mengamankan input data teks yang diperbarui
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $id_anggota = $_POST['id_anggota'];
    
    // Cek duplikasi username (kecuali username milik user itu sendiri)
    $check = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND id_user!='$id'");
    if(mysqli_num_rows($check) > 0){
        // Jika username sudah dipakai orang lain, tampilkan alert gagal
        echo "<script>alert('Username sudah terdaftar! Gunakan username lain.');</script>";
    } else {
        // Jika id_anggota kosong, set sebagai NULL untuk query MySQL
        $anggota_val = ($id_anggota === "") ? "NULL" : "'$id_anggota'";
        
        // Logika query dinamis: jika field password diisi, enkripsi password baru dengan MD5 dan sertakan ke query UPDATE.
        // Jika kosong, abaikan pembaruan password agar password lama tidak hilang/tertimpa.
        if(!empty($password)) {
            $pass_hash = md5($password);
            $q = "UPDATE admin SET nama='$nama', username='$username', password='$pass_hash', role='$role', id_anggota=$anggota_val WHERE id_user='$id'";
        } else {
            $q = "UPDATE admin SET nama='$nama', username='$username', role='$role', id_anggota=$anggota_val WHERE id_user='$id'";
        }
        
        // Menjalankan query update ke database
        $update = mysqli_query($conn, $q);
        if($update){
            // Jika sukses, tampilkan alert sukses dan kembali ke index.php
            echo "<script>
            alert('User berhasil diperbarui!');
            window.location='index.php';
            </script>";
        } else {
            // Tampilkan error jika query bermasalah
            echo "<script>alert('Gagal memperbarui user! " . mysqli_error($conn) . "');</script>";
        }
    }
}

// Menentukan judul halaman dinamis
$page_title = "Edit User - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Edit User -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit User System</h5>
    </div>
    <div class="card-body">
        <!-- Form edit user dengan method POST -->
        <form method="POST">
            <!-- ID User (Hanya Tampil / Read-only) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">ID User</label>
                <input type="text" name="id_user" class="form-control" value="<?= htmlspecialchars($data['id_user']); ?>" readonly>
            </div>
            
            <!-- Input Nama Lengkap -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']); ?>" required autofocus>
            </div>

            <!-- Input Username -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($data['username']); ?>" required>
            </div>

            <!-- Input Password Baru (Opsional, diisi jika ingin diganti) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Password <span class="text-muted small">(Kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" class="form-control" placeholder="Ketik password baru...">
            </div>

            <!-- Pilihan Role (Terpilih otomatis sesuai data lama) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select" required>
                    <option value="user" <?= $data['role'] === 'user' ? 'selected' : ''; ?>>User Biasa / Anggota</option>
                    <option value="admin" <?= $data['role'] === 'admin' ? 'selected' : ''; ?>>Administrator</option>
                </select>
            </div>

            <!-- Dropdown Pilihan Hubungan Anggota (Otomatis selected jika cocok) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Hubungkan dengan Anggota Perpustakaan <span class="text-muted small">(Opsional)</span></label>
                <select name="id_anggota" class="form-select">
                    <option value="">-- Tidak Dihubungkan --</option>
                    <?php
                    $ang = mysqli_query($conn, "SELECT id_anggota, nama FROM anggota ORDER BY nama ASC");
                    while($row = mysqli_fetch_assoc($ang)) {
                        // Cek apakah id_anggota di database user cocok dengan opsi perulangan ini
                        $selected = ($row['id_anggota'] == $data['id_anggota']) ? "selected" : "";
                        echo "<option value='{$row['id_anggota']}' $selected>{$row['nama']} (ID: {$row['id_anggota']})</option>";
                    }
                    ?>
                </select>
            </div>
            
            <!-- Tombol Aksi Simpan Perubahan & Kembali -->
            <div class="d-flex gap-2">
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
