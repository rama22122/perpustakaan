<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Memeriksa jika tombol submit form dengan name='simpan' sudah dikirim
if(isset($_POST['simpan'])){
    // Mengambil dan membersihkan input data teks dari form
    $judul       = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang   = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $penerbit    = mysqli_real_escape_string($conn, $_POST['penerbit']);
    // Mengonversi input tahun menjadi integer
    $tahun       = (int)$_POST['tahun'];
    $isbn        = mysqli_real_escape_string($conn, $_POST['isbn']);
    $tgl_input   = mysqli_real_escape_string($conn, $_POST['tgl_input']);
    // Mengonversi input halaman menjadi integer
    $jml_halaman = (int)$_POST['jml_halaman'];
    $id_kategori = $_POST['id_kategori'];

    // Jika kategori tidak dipilih (kosong), set nilainya menjadi NULL untuk MySQL
    $kategori_val = ($id_kategori === "") ? "NULL" : "'$id_kategori'";

    // Menyiapkan sintaks query SQL Insert data buku
    $query = "INSERT INTO buku (judul, pengarang, penerbit, tahun, isbn, tgl_input, jml_halaman, id_kategori) 
              VALUES ('$judul', '$pengarang', '$penerbit', '$tahun', '$isbn', '$tgl_input', $jml_halaman, $kategori_val)";
    
    // Menjalankan query ke database
    $insert = mysqli_query($conn, $query);

    // Memeriksa keberhasilan penambahan data
    if($insert){
        // Jika sukses, tampilkan notifikasi alert dan arahkan kembali ke index.php
        echo "<script>
        alert('Buku berhasil ditambahkan!');
        window.location='index.php';
        </script>";
    } else {
        // Jika gagal, tampilkan pesan error dari MySQL
        echo "<script>
        alert('Gagal menambahkan buku! " . mysqli_error($conn) . "');
        </script>";
    }
}

// Menentukan judul halaman dinamis
$page_title = "Tambah Buku - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Tambah Buku -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-plus text-primary me-2"></i>Tambah Buku Baru</h5>
    </div>
    <div class="card-body">
        <!-- Form input buku dengan method POST -->
        <form method="POST">
            <!-- Judul Buku -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Buku</label>
                <input type="text" name="judul" class="form-control" placeholder="Ketik judul buku..." required autofocus>
            </div>

            <!-- Pengarang Buku -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Pengarang</label>
                <input type="text" name="pengarang" class="form-control" placeholder="Ketik nama pengarang..." required>
            </div>

            <!-- Penerbit Buku -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" placeholder="Ketik penerbit buku..." required>
            </div>

            <!-- Tahun & ISBN (2 kolom sebaris) -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tahun Terbit</label>
                    <input type="number" name="tahun" class="form-control" value="<?= date('Y'); ?>" min="1800" max="2100" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">ISBN</label>
                    <input type="text" name="isbn" class="form-control" placeholder="Contoh: 978-602-..." required>
                </div>
            </div>

            <!-- Tanggal Input & Jumlah Halaman (2 kolom sebaris) -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Input</label>
                    <input type="date" name="tgl_input" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jumlah Halaman</label>
                    <input type="number" name="jml_halaman" class="form-control" value="200" min="1" required>
                </div>
            </div>

            <!-- Pilihan Kategori Buku (Diambil secara dinamis dari tabel kategori_buku) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Buku</label>
                <select name="id_kategori" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    // Query mengambil daftar kategori terurut nama kategori A-Z
                    $kat = mysqli_query($conn, "SELECT * FROM kategori_buku ORDER BY nama_kategori ASC");
                    // Perulangan menampilkan setiap opsi kategori
                    while($row = mysqli_fetch_assoc($kat)) {
                        echo "<option value='{$row['id_kategori']}'>{$row['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Tombol Aksi Simpan & Kembali -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" name="simpan" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Buku</button>
                <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php
// Menyertakan layout footer
include "../layout/footer.php";
?>