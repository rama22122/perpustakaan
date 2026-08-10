<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Memeriksa jika tombol 'simpan' (submit peminjaman) dikirim
if(isset($_POST['simpan'])){
    // Membersihkan input form
    $id_anggota = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $tgl_pinjam = mysqli_real_escape_string($conn, $_POST['tgl_pinjam']);
    $lama_pinjam = (int)$_POST['lama_pinjam'];
    $id_denda = mysqli_real_escape_string($conn, $_POST['id_denda']);
    $id_user = $_SESSION['id_user']; // ID Petugas yang melayani peminjaman

    // Menghitung tanggal jatuh tempo pengembalian berdasarkan tgl_pinjam + lama_pinjam hari
    $tgl_kembali = date('Y-m-d', strtotime($tgl_pinjam . ' + ' . $lama_pinjam . ' days'));

    // Mengambil nominal denda dari tabel denda agar nilai nominal denda saat transaksi tersimpan permanen (anti-perubahan di masa depan)
    $denda_query = mysqli_query($conn, "SELECT nominal FROM denda WHERE id_denda='$id_denda'");
    $denda_data = mysqli_fetch_assoc($denda_query);
    $nominal_denda = $denda_data ? $denda_data['nominal'] : 0;

    // Memulai SQL Transaction untuk menyisipkan data ke peminjaman (induk/master) dan detail_pinjam (anak/detail)
    mysqli_begin_transaction($conn);

    try {
        // 1. Insert ke tabel peminjaman
        $insert_peminjaman = mysqli_query($conn, "
            INSERT INTO peminjaman (tgl_pinjam, lama_pinjam, nominal_denda, id_anggota, id_denda, id_user) 
            VALUES ('$tgl_pinjam', '$lama_pinjam', '$nominal_denda', '$id_anggota', '$id_denda', '$id_user')
        ");
        
        // Mengambil ID Peminjaman (primary key auto-increment) yang baru saja terbuat
        $id_pinjam = mysqli_insert_id($conn);

        // 2. Insert ke tabel detail_pinjam (menyimpan relasi ID Peminjaman, ID Buku, dan Tanggal Harus Kembali)
        $insert_detail = mysqli_query($conn, "
            INSERT INTO detail_pinjam (id_pinjam, id_buku, tgl_kembali) 
            VALUES ('$id_pinjam', '$id_buku', '$tgl_kembali')
        ");

        // Melakukan commit transaksi jika kedua insert berhasil
        mysqli_commit($conn);

        echo "<script>
        alert('Peminjaman Berhasil!');
        window.location='index.php';
        </script>";

    } catch (Exception $e) {
        // Batalkan seluruh perubahan jika salah satu insert gagal
        mysqli_rollback($conn);
        echo "<script>alert('Gagal melakukan peminjaman! Error: " . $e->getMessage() . "');</script>";
    }
}

// Menentukan judul halaman dinamis
$page_title = "Transaksi Peminjaman - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="card shadow-sm border-0 mb-4 max-width-600 mx-auto">
    <!-- Header Card Form Transaksi Peminjaman -->
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-slate-800 fw-bold"><i class="fa-solid fa-plus text-primary me-2"></i>Transaksi Peminjaman Buku</h5>
    </div>
    <div class="card-body">
        <form method="POST">
            <!-- Pilihan Anggota Perpustakaan dengan fitur pencarian Auto-complete (HTML5 datalist) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Anggota Perpustakaan</label>
                <input type="text" list="anggota-list" id="anggota-input" class="form-control" placeholder="Ketik nama anggota..." required autofocus autocomplete="off">
                <!-- ID Anggota tersembunyi yang akan dikirim via POST -->
                <input type="hidden" name="id_anggota" id="id_anggota">
                <datalist id="anggota-list">
                    <?php
                    $ang = mysqli_query($conn, "SELECT * FROM anggota");
                    while($d = mysqli_fetch_array($ang)){
                        echo "<option data-id='{$d['id_anggota']}' value='{$d['nama']} (ID: {$d['id_anggota']})'></option>";
                    }
                    ?>
                </datalist>
                <div class="form-text small">Pilih anggota dari daftar drop-down.</div>
            </div>

            <!-- Pilihan Buku Perpustakaan dengan fitur pencarian Auto-complete (HTML5 datalist) -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Buku Yang Dipinjam</label>
                <input type="text" list="buku-list" id="buku-input" class="form-control" placeholder="Ketik judul buku..." required autocomplete="off">
                <!-- ID Buku tersembunyi yang akan dikirim via POST -->
                <input type="hidden" name="id_buku" id="id_buku">
                <datalist id="buku-list">
                    <?php
                    $buk = mysqli_query($conn, "SELECT * FROM buku");
                    while($b = mysqli_fetch_array($buk)){
                        echo "<option data-id='{$b['id_buku']}' value='{$b['judul']} (ISBN: {$b['isbn']})'></option>";
                    }
                    ?>
                </datalist>
                <div class="form-text small">Pilih buku dari daftar drop-down.</div>
            </div>

            <!-- Input Tanggal Pinjam -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" id="tgl_pinjam" class="form-control" value="<?= date('Y-m-d'); ?>" required>
            </div>

            <!-- Input Durasi / Lama Pinjam -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Lama Pinjam (Hari)</label>
                <input type="number" name="lama_pinjam" id="lama_pinjam" class="form-control" value="3" min="1" required>
            </div>

            <!-- Pilihan Tarif Denda yang Berlaku untuk Transaksi Ini -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Tarif Denda Keterlambatan</label>
                <select name="id_denda" class="form-select" required>
                    <option value="" disabled selected>-- Pilih Tarif Denda per Hari --</option>
                    <?php
                    $den = mysqli_query($conn, "SELECT * FROM denda ORDER BY nominal ASC");
                    while($row = mysqli_fetch_assoc($den)) {
                        echo "<option value='{$row['id_denda']}'>Rp " . number_format($row['nominal'], 0, ',', '.') . " / Hari</option>";
                    }
                    ?>
                </select>
            </div>
            
            <!-- Tombol Aksi Simpan & Kembali -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" name="simpan" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Peminjaman</button>
                <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<script>
// JavaScript untuk membaca ID Anggota ketika Admin memilih nama di datalist
document.getElementById('anggota-input').addEventListener('input', function() {
    var val = this.value;
    var opts = document.querySelectorAll('#anggota-list option');
    var idInput = document.getElementById('id_anggota');
    idInput.value = ""; // Reset nilai awal
    for (var i = 0; i < opts.length; i++) {
        if (opts[i].value === val) {
            idInput.value = opts[i].getAttribute('data-id'); // Set ID Anggota asli
            break;
        }
    }
});

// JavaScript untuk membaca ID Buku ketika Admin memilih judul di datalist
document.getElementById('buku-input').addEventListener('input', function() {
    var val = this.value;
    var opts = document.querySelectorAll('#buku-list option');
    var idInput = document.getElementById('id_buku');
    idInput.value = ""; // Reset nilai awal
    for (var i = 0; i < opts.length; i++) {
        if (opts[i].value === val) {
            idInput.value = opts[i].getAttribute('data-id'); // Set ID Buku asli
            break;
        }
    }
});

// Validasi Form sebelum dikirim ke PHP (Memastikan ID Anggota dan Buku tidak kosong / valid)
document.querySelector('form').addEventListener('submit', function(e) {
    var idAnggota = document.getElementById('id_anggota').value;
    var idBuku = document.getElementById('id_buku').value;
    if (!idAnggota) {
        alert('Silakan pilih Anggota yang valid dari daftar dropdown!');
        e.preventDefault(); // Batalkan pengiriman form
        return false;
    }
    if (!idBuku) {
        alert('Silakan pilih Buku yang valid dari daftar dropdown!');
        e.preventDefault(); // Batalkan pengiriman form
        return false;
    }
});
</script>

<?php
// Menyertakan layout footer
include "../layout/footer.php";
?>