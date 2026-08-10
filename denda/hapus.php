<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil ID Denda yang akan dihapus dari parameter GET URL
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Memeriksa jika ID tidak kosong
if(!empty($id)){
    // Query menghapus data denda berdasarkan ID
    $delete = mysqli_query($conn, "DELETE FROM denda WHERE id_denda='$id'");
    
    // Memeriksa jika query hapus berhasil
    if($delete){
        // Alert sukses dan alihkan kembali ke index.php
        echo "<script>
        alert('Nominal denda berhasil dihapus!');
        window.location='index.php';
        </script>";
    } else {
        // Alert gagal dan alihkan kembali ke index.php
        echo "<script>
        alert('Gagal menghapus nominal denda!');
        window.location='index.php';
        </script>";
    }
} else {
    // Jika ID denda kosong, langsung redirect ke index.php
    header("Location: index.php");
}
?>
