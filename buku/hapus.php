<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil ID buku yang akan dihapus dari parameter GET
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Melakukan eksekusi query hapus data buku berdasarkan ID dari database
mysqli_query($conn,"DELETE FROM buku WHERE id_buku='$id'");

// Tampilkan alert pemberitahuan bahwa data berhasil dihapus dan arahkan kembali ke index.php
echo "<script>
alert('Data berhasil dihapus');
window.location='index.php';
</script>";
?>