<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil ID Denda dari parameter GET URL dan mengamankannya
$id = mysqli_real_escape_string($conn, $_GET['id']);
// Query mengambil data denda lama berdasarkan ID untuk ditampilkan ke form
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM denda WHERE id_denda='$id'"));

// Jika data denda tidak ditemukan, kembalikan ke halaman index
if(!$data) {
    header("Location: index.php");
    exit;
}

// Memeriksa jika tombol 'update' (submit form) sudah ditekan oleh admin
if(isset($_POST['update'])){
    // Membersihkan dan mengamankan input nominal denda yang baru
    $nominal = mysqli_real_escape_string($conn, $_POST['nominal']);
    
    // Validasi memastikan nominal tidak kosong
    if(!empty($nominal)){
        // Melakukan query update nominal denda berdasarkan ID denda
        $update = mysqli_query($conn, "UPDATE denda SET nominal='$nominal' WHERE id_denda='$id'");
        
        // Memeriksa keberhasilan query update
        if($update){
            // Jika berhasil, tampilkan alert sukses dan kembali ke index.php
            echo "<script>
            alert('Nominal denda berhasil diperbarui!');
            window.location='index.php';
            </script>";
        } else {
            // Jika gagal, tampilkan alert gagal
            echo "<script>
            alert('Gagal memperbarui denda!');
            </script>";
        }
    }
}

// Menentukan judul halaman dinamis
$page_title = "Edit Denda - Smart Library";
// Menyertakan struktur layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Edit Denda -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Nominal Denda</h5>
    </div>
    <div class="card-body">
        <!-- Form edit nominal denda dengan method POST -->
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nominal Denda (Rupiah)</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <!-- Mengisi input dengan nominal denda lama dari database -->
                    <input type="number" name="nominal" class="form-control" value="<?= (int)$data['nominal']; ?>" required autofocus min="0">
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <!-- Tombol aksi Simpan Perubahan & Kembali -->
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
