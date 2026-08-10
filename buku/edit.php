<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Mengambil ID Buku dari URL parameter GET dan mengamankannya
$id = mysqli_real_escape_string($conn, $_GET['id']);
// Query mengambil data buku lama berdasarkan ID untuk ditampilkan di form
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id'"));

// Jika data buku tidak ditemukan, kembalikan ke halaman index.php
if(!$data) {
    header("Location: index.php");
    exit;
}

// Memeriksa jika form submit dengan name='update' dikirim
if(isset($_POST['update'])){
    // Mengambil dan mengamankan input data teks yang diperbarui
    $judul       = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang   = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $penerbit    = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun       = (int)$_POST['tahun'];
    $isbn        = mysqli_real_escape_string($conn, $_POST['isbn']);
    $tgl_input   = mysqli_real_escape_string($conn, $_POST['tgl_input']);
    $jml_halaman = (int)$_POST['jml_halaman'];
    $id_kategori = $_POST['id_kategori'];

    // Jika kategori tidak dipilih (kosong), set nilainya menjadi NULL
    $kategori_val = ($id_kategori === "") ? "NULL" : "'$id_kategori'";

    // Sintaks SQL query untuk memperbarui (update) data buku
    $query = "UPDATE buku SET 
                judul='$judul', 
                pengarang='$pengarang', 
                penerbit='$penerbit', 
                tahun='$tahun', 
                isbn='$isbn', 
                tgl_input='$tgl_input', 
                jml_halaman=$jml_halaman, 
                id_kategori=$kategori_val 
              WHERE id_buku='$id'";
    
    // Menjalankan query update ke database
    $update = mysqli_query($conn, $query);

    // Memeriksa hasil eksekusi query update
    if($update){
        // Jika sukses, tampilkan alert dan redirect ke halaman index
        echo "<script>
        alert('Buku berhasil diperbarui!');
        window.location='index.php';
        </script>";
    } else {
        // Jika gagal, tampilkan alert gagal dengan error MySQL
        echo "<script>
        alert('Gagal memperbarui buku! " . mysqli_error($conn) . "');
        </script>";
    }
}

// Menentukan judul halaman dinamis
$page_title = "Edit Buku - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Edit Buku -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Buku</h5>
    </div>
    <div class="card-body">
        <!-- Form edit buku dengan method POST -->
        <form method="POST">
            <!-- Input Judul Buku (diisi data lama) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Buku</label>
                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']); ?>" required autofocus>
            </div>

            <!-- Input Pengarang (diisi data lama) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Pengarang</label>
                <input type="text" name="pengarang" class="form-control" value="<?= htmlspecialchars($data['pengarang']); ?>" required>
            </div>

            <!-- Input Penerbit (diisi data lama) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($data['penerbit']); ?>" required>
            </div>

            <!-- Tahun Terbit & ISBN (diisi data lama) -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tahun Terbit</label>
                    <input type="number" name="tahun" class="form-control" value="<?= htmlspecialchars($data['tahun']); ?>" min="1800" max="2100" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">ISBN</label>
                    <input type="text" name="isbn" class="form-control" value="<?= htmlspecialchars($data['isbn']); ?>" required>
                </div>
            </div>

            <!-- Tanggal Input & Jumlah Halaman (diisi data lama) -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Input</label>
                    <input type="date" name="tgl_input" class="form-control" value="<?= htmlspecialchars($data['tgl_input']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Jumlah Halaman</label>
                    <input type="number" name="jml_halaman" class="form-control" value="<?= htmlspecialchars($data['jml_halaman']); ?>" min="1" required>
                </div>
            </div>

            <!-- Dropdown Pilihan Kategori dengan opsi terpilih otomatis (selected) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Buku</label>
                <select name="id_kategori" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $kat = mysqli_query($conn, "SELECT * FROM kategori_buku ORDER BY nama_kategori ASC");
                    while($row = mysqli_fetch_assoc($kat)) {
                        // Jika id_kategori dari loop sama dengan id_kategori buku saat ini, beri atribut selected
                        $selected = ($row['id_kategori'] == $data['id_kategori']) ? "selected" : "";
                        echo "<option value='{$row['id_kategori']}' $selected>{$row['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Tombol Aksi Simpan Perubahan & Kembali -->
            <div class="d-flex gap-2 mt-4">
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