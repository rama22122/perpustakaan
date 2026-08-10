<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Menyertakan koneksi database
include "../config/koneksi.php";

// 1. Memeriksa parameter ID Buku yang dikirim melalui request GET
if (!isset($_GET['id'])) {
    echo "<script>
        alert('ID Buku tidak ditemukan!');
        window.location='../buku/index.php';
    </script>";
    exit;
}

$id_buku = mysqli_real_escape_string($conn, $_GET['id']);
$id_anggota = $_SESSION['id_anggota'];

// 2. Validasi Keamanan: Memeriksa apakah akun pengguna terhubung ke data Anggota
if (empty($id_anggota)) {
    echo "<script>
        alert('Error: Akun Anda tidak terhubung ke data Anggota. Silakan hubungi admin.');
        window.location='../buku/index.php';
    </script>";
    exit;
}

// 3. Memeriksa keberadaan Buku di database
$buku_query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");
$buku = mysqli_fetch_assoc($buku_query);

if (!$buku) {
    echo "<script>
        alert('Buku tidak ditemukan!');
        window.location='../buku/index.php';
    </script>";
    exit;
}

// 4. Validasi Duplikasi: Memeriksa apakah anggota sedang meminjam buku ini dan belum dikembalikan
$check_query = mysqli_query($conn, "
    SELECT dp.* 
    FROM detail_pinjam dp 
    JOIN peminjaman p ON dp.id_pinjam = p.id_pinjam 
    WHERE p.id_anggota = '$id_anggota' AND dp.id_buku = '$id_buku' AND p.tanggal_dikembalikan IS NULL
");

if (mysqli_num_rows($check_query) > 0) {
    echo "<script>
        alert('Anda sedang meminjam buku ini!');
        window.location='../buku/index.php';
    </script>";
    exit;
}

// 5. Inisialisasi Data Peminjaman Mandiri
$tgl_pinjam = date("Y-m-d");
$lama_pinjam = 3; // Lama peminjaman default adalah 3 hari
$tgl_kembali = date("Y-m-d", strtotime("+3 days")); // Hitung tanggal jatuh tempo kembali (+3 hari)

// 6. Mengambil tarif denda termurah dari database sebagai tarif default untuk anggota
$denda_query = mysqli_query($conn, "SELECT id_denda, nominal FROM denda ORDER BY nominal ASC LIMIT 1");
$denda_data = mysqli_fetch_assoc($denda_query);
$id_denda = $denda_data ? $denda_data['id_denda'] : "NULL";
$nominal_denda = $denda_data ? $denda_data['nominal'] : 500.00;

// Memulai SQL Transaction untuk integritas data Master-Detail
mysqli_begin_transaction($conn);

try {
    // 1. Insert data peminjaman ke tabel peminjaman (id_user di-set NULL karena peminjaman mandiri)
    $denda_id_val = ($id_denda === "NULL") ? "NULL" : "'$id_denda'";
    mysqli_query($conn, "
        INSERT INTO peminjaman (tgl_pinjam, lama_pinjam, nominal_denda, id_anggota, id_denda, id_user) 
        VALUES ('$tgl_pinjam', '$lama_pinjam', '$nominal_denda', '$id_anggota', $denda_id_val, NULL)
    ");
    // Ambil ID Peminjaman yang baru saja disimpan
    $id_pinjam = mysqli_insert_id($conn);

    // 2. Insert detail peminjaman (buku dan tgl_kembali) ke tabel detail_pinjam
    mysqli_query($conn, "
        INSERT INTO detail_pinjam (id_pinjam, id_buku, tgl_kembali) 
        VALUES ('$id_pinjam', '$id_buku', '$tgl_kembali')
    ");

    // Lakukan commit jika transaksi sukses
    mysqli_commit($conn);
    
    echo "<script>
        alert('Peminjaman buku berhasil!');
        window.location='../dashboard.php';
    </script>";
} catch (Exception $e) {
    // Lakukan rollback jika terjadi kegagalan insert
    mysqli_rollback($conn);
    echo "<script>
        alert('Gagal melakukan peminjaman! Silakan coba lagi.');
        window.location='../buku/index.php';
    </script>";
}
exit;
?>
