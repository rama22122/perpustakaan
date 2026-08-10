<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// =========================================================================
// Logika Generator Otomatis ID User (Format: USR0001, USR0002, dst)
// =========================================================================
// Mengambil id_user terakhir dari database
$query_id = mysqli_query($conn, "SELECT id_user FROM admin ORDER BY id_user DESC LIMIT 1");
if(mysqli_num_rows($query_id) > 0){
    $last_id = mysqli_fetch_assoc($query_id)['id_user'];
    // Memotong string USR dan mengambil angkanya (misal: "USR0005" -> 5)
    $num = (int)substr($last_id, 3);
    // Menambah nilai angka dengan 1 dan melakukan padding nol di sebelah kiri hingga 4 digit
    $new_id = "USR" . str_pad($num + 1, 4, "0", STR_PAD_LEFT);
} else {
    // Jika belum ada user sama sekali, default ke USR0001
    $new_id = "USR0001";
}

// Memeriksa jika tombol 'simpan' (submit form) sudah dikirim
if(isset($_POST['simpan'])){
    // Membersihkan input form agar terhindar dari SQL Injection
    $id_user = mysqli_real_escape_string($conn, $_POST['id_user']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    // Mengamankan password menggunakan hash MD5
    $password = md5($_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $id_anggota = $_POST['id_anggota'];
    
    // Cek duplikasi username: Memeriksa apakah username sudah dipakai oleh user lain
    $check = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    if(mysqli_num_rows($check) > 0){
        // Jika ada, tampilkan notifikasi alert bahwa username ditolak
        echo "<script>alert('Username sudah terdaftar! Gunakan username lain.');</script>";
    } else {
        // Jika id_anggota tidak dipilih (kosong), set sebagai NULL di query MySQL
        $anggota_val = ($id_anggota === "") ? "NULL" : "'$id_anggota'";
        // Query insert user baru ke tabel admin
        $q = "INSERT INTO admin (id_user, nama, username, password, role, id_anggota) 
              VALUES ('$id_user', '$nama', '$username', '$password', '$role', $anggota_val)";
        
        $insert = mysqli_query($conn, $q);
        if($insert){
            // Jika berhasil, tampilkan notifikasi alert dan arahkan ke index.php
            echo "<script>
            alert('User berhasil ditambahkan!');
            window.location='index.php';
            </script>";
        } else {
            // Tampilkan error jika query gagal
            echo "<script>alert('Gagal menambahkan user! " . mysqli_error($conn) . "');</script>";
        }
    }
}

// Menentukan judul halaman dinamis
$page_title = "Tambah User System - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Tambah User -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-plus text-primary me-2"></i>Tambah User Baru</h5>
    </div>
    <div class="card-body">
        <!-- Form tambah user dengan method POST -->
        <form method="POST">
            <!-- ID User (Otomatis & Read-Only / tidak dapat diubah) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">ID User</label>
                <input type="text" name="id_user" class="form-control" value="<?= $new_id; ?>" readonly required>
            </div>
            
            <!-- Nama Lengkap -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Ketik nama lengkap..." required autofocus>
            </div>

            <!-- Username Login -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Ketik username login..." required>
            </div>

            <!-- Password Login -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Ketik password..." required>
            </div>

            <!-- Role User (Akses Hak Sistem) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select" required>
                    <option value="user">User Biasa / Anggota</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>

            <!-- Dropdown Menghubungkan User ke Data Anggota Perpustakaan -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Hubungkan dengan Anggota Perpustakaan <span class="text-muted small">(Opsional)</span></label>
                <select name="id_anggota" class="form-select">
                    <option value="">-- Tidak Dihubungkan --</option>
                    <?php
                    // Query untuk menampilkan seluruh daftar anggota secara urut abjad
                    $ang = mysqli_query($conn, "SELECT id_anggota, nama FROM anggota ORDER BY nama ASC");
                    while($row = mysqli_fetch_assoc($ang)) {
                        echo "<option value='{$row['id_anggota']}'>{$row['nama']} (ID: {$row['id_anggota']})</option>";
                    }
                    ?>
                </select>
            </div>
            
            <!-- Tombol Aksi Simpan & Kembali -->
            <div class="d-flex gap-2">
                <button type="submit" name="simpan" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan</button>
                <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php
// Menyertakan layout footer
include "../layout/footer.php";
?>
