<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil ID User yang akan dihapus dari parameter GET URL
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Memeriksa jika ID tidak kosong
if(!empty($id)){
    // Validasi Keamanan: Cegah penghapusan akun milik sendiri yang sedang aktif login
    if ($id === $_SESSION['id_user']) {
        echo "<script>
        alert('Anda tidak bisa menghapus akun Anda sendiri!');
        window.location='index.php';
        </script>";
        exit; // Hentikan script jika melanggar
    }
    
    // Menjalankan query SQL untuk menghapus user berdasarkan ID User
    $delete = mysqli_query($conn, "DELETE FROM admin WHERE id_user='$id'");
    
    // Mengecek keberhasilan proses hapus
    if($delete){
        // Tampilkan alert sukses dan kembali ke index.php
        echo "<script>
        alert('User berhasil dihapus!');
        window.location='index.php';
        </script>";
    } else {
        // Tampilkan alert gagal jika bermasalah dan kembali ke index.php
        echo "<script>
        alert('Gagal menghapus user!');
        window.location='index.php';
        </script>";
    }
} else {
    // Jika ID kosong, langsung redirect ke index.php
    header("Location: index.php");
}
?>
