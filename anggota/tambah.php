<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Memeriksa jika tombol submit 'simpan' ditekan oleh admin
if(isset($_POST['simpan'])){
    // Membersihkan dan mengamankan input data dari form
    $kode = mysqli_real_escape_string($conn, $_POST['kode']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jk = mysqli_real_escape_string($conn, $_POST['jk']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $hp = mysqli_real_escape_string($conn, $_POST['hp']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Memulai SQL Transaction untuk memastikan kedua operasi insert (anggota & akun login) berjalan sukses seluruhnya.
    // Jika salah satu gagal, maka perubahan akan dibatalkan otomatis (rollback).
    mysqli_begin_transaction($conn);
    try {
        // 1. Memasukkan data ke tabel anggota
        mysqli_query($conn, "INSERT INTO anggota (kode_anggota, nama, jenis_kelamin, alamat, no_hp, email) 
                             VALUES ('$kode', '$nama', '$jk', '$alamat', '$hp', '$email')");
        
        // Mengambil ID anggota terakhir yang baru saja digenerate oleh auto-increment database
        $id_anggota = mysqli_insert_id($conn);

        // Jika kolom username dan password diisi, buat akun login untuk anggota tersebut
        if (!empty($username) && !empty($password)) {
            // Pembuatan format ID User otomatis (contoh USR0001, USR0002 dst)
            // Mengambil ID terbesar saat ini pada tabel admin
            $query_max = mysqli_query($conn, "SELECT MAX(id_user) AS max_id FROM admin");
            $data_max = mysqli_fetch_assoc($query_max);
            $max_id = $data_max['max_id'];
            
            // Mengambil 4 digit angka di akhir id_user (memotong string USR)
            $num = $max_id ? (int)substr($max_id, 3) : 0;
            $next_num = $num + 1;
            // Pad angka dengan nol di depan agar total 4 digit (misal USR0001)
            $id_user = "USR" . sprintf("%04d", $next_num);

            // Mengenkripsi password dengan MD5 sebelum disimpan
            $password_md5 = md5($password);

            // 2. Memasukkan data akun login anggota ke tabel admin (dengan role 'user')
            mysqli_query($conn, "INSERT INTO admin (id_user, nama, username, password, role, id_anggota) 
                                 VALUES ('$id_user', '$nama', '$username', '$password_md5', 'user', '$id_anggota')");
        }

        // Jika semua operasi sukses tanpa error, lakukan commit ke database
        mysqli_commit($conn);
        echo "<script>
            alert('Data Anggota dan Akun Login Berhasil Ditambahkan');
            window.location='index.php';
        </script>";
    } catch (Exception $e) {
        // Jika ada kegagalan / Exception, batalkan seluruh perubahan (rollback) untuk menjaga konsistensi database
        mysqli_rollback($conn);
        echo "<script>
            alert('Gagal menambahkan anggota! Silakan coba lagi.');
            window.location='tambah.php';
        </script>";
    }
}

// Menentukan judul halaman dinamis
$page_title = "Tambah Anggota - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Tambah Anggota -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-plus text-primary me-2"></i>Tambah Anggota Baru</h5>
    </div>
    <div class="card-body">
        <!-- Form Tambah Anggota dengan method POST -->
        <form method="POST">
            <!-- Input Kode Anggota -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Anggota</label>
                <input type="text" name="kode" class="form-control" placeholder="Contoh: AGG001" required autofocus>
            </div>

            <!-- Input Nama Lengkap -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Ketik nama anggota..." required>
            </div>

            <!-- Pilihan Jenis Kelamin -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Kelamin</label>
                <select name="jk" class="form-select" required>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <!-- Input Alamat -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" placeholder="Ketik alamat lengkap..." required></textarea>
            </div>

            <!-- Input Nomor HP -->
            <div class="mb-3">
                <label class="form-label fw-semibold">No HP</label>
                <input type="text" name="hp" class="form-control" placeholder="Contoh: 081234567890" required>
            </div>

            <!-- Input Email -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Contoh: nama@domain.com" required>
            </div>

            <!-- Pembatas & Sub-Form Pembuatan Akun Login (Opsional) -->
            <hr class="my-4">
            <h5 class="text-slate-800 fw-bold mb-3"><i class="fa-solid fa-key text-warning me-2"></i>Informasi Akun Login <span class="text-muted small fw-normal">(Opsional)</span></h5>

            <!-- Input Username untuk Akun Login Anggota -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Kosongkan jika tidak ingin membuat akun login">
            </div>

            <!-- Input Password untuk Akun Login Anggota -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin membuat akun login">
            </div>

            <!-- Tombol Aksi Simpan & Kembali -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" name="simpan" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data</button>
                <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php
// Menyertakan layout footer
include "../layout/footer.php";
?>