<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Memeriksa jika tombol 'simpan' ditekan oleh admin
if(isset($_POST['simpan'])){
    // Membersihkan input nominal dari potensi SQL Injection
    $nominal = mysqli_real_escape_string($conn, $_POST['nominal']);
    
    // Memeriksa jika nominal tidak kosong
    if(!empty($nominal)){
        // Query insert nominal denda ke tabel denda
        $insert = mysqli_query($conn, "INSERT INTO denda (nominal) VALUES ('$nominal')");
        
        // Cek apakah query berhasil dijalankan
        if($insert){
            // Tampilkan alert sukses dan redirect ke index.php
            echo "<script>
            alert('Nominal denda berhasil ditambahkan!');
            window.location='index.php';
            </script>";
        } else {
            // Tampilkan alert gagal jika query bermasalah
            echo "<script>
            alert('Gagal menambahkan denda!');
            </script>";
        }
    }
}

// Menentukan judul halaman dinamis
$page_title = "Tambah Denda - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Tambah Denda -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-plus text-primary me-2"></i>Tambah Nominal Denda</h5>
    </div>
    <div class="card-body">
        <!-- Form input nominal denda dengan method POST -->
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nominal Denda (Rupiah)</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <!-- Input bertipe number untuk mencegah input huruf, minimal bernilai 0 -->
                    <input type="number" name="nominal" class="form-control" placeholder="Contoh: 500" required autofocus min="0">
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <!-- Tombol aksi Simpan & Kembali -->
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
