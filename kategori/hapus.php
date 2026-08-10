<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil ID Kategori yang dikirimkan lewat URL (parameter GET) dan mengamankannya
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Memeriksa jika ID tidak kosong
if(!empty($id)){
    // Melakukan query hapus kategori dari database berdasarkan ID
    $delete = mysqli_query($conn, "DELETE FROM kategori_buku WHERE id_kategori='$id'");
    
    // Mengecek keberhasilan proses hapus
    if($delete){
        // Jika sukses, tampilkan alert dan redirect ke index.php
        echo "<script>
        alert('Kategori berhasil dihapus!');
        window.location='index.php';
        </script>";
    } else {
        // Jika gagal, tampilkan alert gagal dan redirect ke index.php
        echo "<script>
        alert('Gagal menghapus kategori!');
        window.location='index.php';
        </script>";
    }
} else {
    // Jika ID kosong, langsung redirect ke index.php
    header("Location: index.php");
}
?>
