<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Memeriksa apakah tombol 'simpan' (submit form) sudah ditekan
if(isset($_POST['simpan'])){
    // Mengamankan string nama kategori yang diinputkan pengguna dari SQL Injection
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    
    // Validasi memastikan input tidak kosong
    if(!empty($nama_kategori)){
        // Menjalankan query insert data ke tabel kategori_buku
        $insert = mysqli_query($conn, "INSERT INTO kategori_buku (nama_kategori) VALUES ('$nama_kategori')");
        
        // Memeriksa keberhasilan query insert
        if($insert){
            // Jika berhasil, tampilkan alert sukses dan redirect ke halaman index
            echo "<script>
            alert('Kategori berhasil ditambahkan!');
            window.location='index.php';
            </script>";
        } else {
            // Jika gagal, tampilkan alert gagal
            echo "<script>
            alert('Gagal menambahkan kategori!');
            </script>";
        }
    }
}

// Menentukan judul halaman dinamis
$page_title = "Tambah Kategori Buku - Smart Library";
// Menyertakan struktur layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Tambah Kategori -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-plus text-primary me-2"></i>Tambah Kategori Buku</h5>
    </div>
    <div class="card-body">
        <!-- Form Tambah Kategori dengan method POST -->
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" placeholder="Ketik nama kategori baru..." required autofocus>
            </div>
            
            <div class="d-flex gap-2">
                <!-- Tombol simpan dan kembali -->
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
