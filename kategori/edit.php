<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil ID Kategori yang akan diedit dari URL parameter GET dan mengamankannya
$id = mysqli_real_escape_string($conn, $_GET['id']);
// Query untuk mengambil data kategori berdasarkan ID dari database
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM kategori_buku WHERE id_kategori='$id'"));

// Jika data kategori tidak ditemukan di database, redirect kembali ke halaman list
if(!$data) {
    header("Location: index.php");
    exit;
}

// Memeriksa apakah tombol 'update' (submit form) sudah ditekan
if(isset($_POST['update'])){
    // Mengamankan inputan nama kategori baru
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    
    // Validasi input tidak boleh kosong
    if(!empty($nama_kategori)){
        // Melakukan query update nama kategori berdasarkan ID kategori
        $update = mysqli_query($conn, "UPDATE kategori_buku SET nama_kategori='$nama_kategori' WHERE id_kategori='$id'");
        
        // Memeriksa keberhasilan query update
        if($update){
            // Jika berhasil, tampilkan alert sukses dan kembali ke index.php
            echo "<script>
            alert('Kategori berhasil diperbarui!');
            window.location='index.php';
            </script>";
        } else {
            // Jika gagal, tampilkan alert gagal
            echo "<script>
            alert('Gagal memperbarui kategori!');
            </script>";
        }
    }
}

// Menentukan judul halaman dinamis
$page_title = "Edit Kategori Buku - Smart Library";
// Menyertakan struktur layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Edit Kategori -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Kategori Buku</h5>
    </div>
    <div class="card-body">
        <!-- Form edit kategori dengan method POST -->
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kategori</label>
                <!-- Menampilkan nilai nama kategori saat ini ke dalam value input text (aman dengan htmlspecialchars) -->
                <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($data['nama_kategori']); ?>" required autofocus>
            </div>
            
            <div class="d-flex gap-2">
                <!-- Tombol simpan perubahan dan kembali -->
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
