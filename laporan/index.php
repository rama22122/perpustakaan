<?php
// Menyertakan pengecekan otentikasi login
include "../config/auth.php";
// Membatasi akses halaman hanya untuk Administrator
restrict_to_admin();
// Menyertakan koneksi database
include "../config/koneksi.php";

// Menentukan judul halaman dinamis
$page_title = "Cetak Laporan - Smart Library";
// Menyertakan layout header
include "../layout/header.php";
?>

<div class="row g-4">
    <!-- Card Laporan Anggota -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="p-3 rounded bg-primary-subtle text-primary me-3">
                            <i class="fa-solid fa-users fa-2xl"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-slate-800">Laporan Anggota</h5>
                    </div>
                    <p class="text-muted small">Cetak seluruh daftar anggota perpustakaan yang aktif dan terdaftar di database sistem.</p>
                </div>
                <!-- Tombol mengarah langsung ke file cetak dengan target _blank agar membuka tab baru -->
                <div class="mt-4">
                    <a href="cetak_anggota.php" target="_blank" class="btn btn-primary w-100 py-2"><i class="fa-solid fa-print me-1"></i> Cetak Laporan</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Laporan Buku -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="p-3 rounded bg-success-subtle text-success me-3">
                            <i class="fa-solid fa-book fa-2xl"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-slate-800">Laporan Buku</h5>
                    </div>
                    <p class="text-muted small">Cetak seluruh koleksi buku perpustakaan lengkap dengan detail pengarang, penerbit, isbn, dan kategori.</p>
                </div>
                <!-- Tombol mengarah langsung ke file cetak buku dengan target _blank -->
                <div class="mt-4">
                    <a href="cetak_buku.php" target="_blank" class="btn btn-success w-100 py-2"><i class="fa-solid fa-print me-1"></i> Cetak Laporan</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Laporan Transaksi Peminjaman -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="p-3 rounded bg-warning-subtle text-warning me-3">
                            <i class="fa-solid fa-receipt fa-2xl"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-slate-800">Laporan Transaksi</h5>
                    </div>
                    <p class="text-muted small">Cetak seluruh riwayat peminjaman dan pengembalian buku, beserta detail keterlambatan dan denda.</p>
                </div>
                <!-- Tombol ini memicu (trigger) penampilan Modal Bootstrap untuk mengisi filter tanggal -->
                <div class="mt-4">
                    <button class="btn btn-warning w-100 py-2 text-dark" data-bs-toggle="modal" data-bs-target="#filterModal">
                        <i class="fa-solid fa-print me-1"></i> Cetak Laporan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================= -->
<!-- MODAL POPUP: FILTER TANGGAL LAPORAN TRANSAKSI           -->
<!-- ======================================================= -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <!-- Form GET yang akan meneruskan parameter ke cetak_transaksi.php di tab baru -->
            <form action="cetak_transaksi.php" method="GET" target="_blank">
                <div class="modal-header bg-warning text-dark py-3">
                    <h5 class="modal-title fw-bold" id="filterModalLabel"><i class="fa-solid fa-filter me-2"></i>Filter Tanggal Laporan</h5>
                    <button type="button" class="btn-close" data-bs-submit="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">Tentukan rentang tanggal transaksi peminjaman. Kosongkan rentang tanggal jika ingin mencetak keseluruhan transaksi.</p>
                    
                    <!-- Input Tanggal Mulai -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" class="form-control">
                    </div>
                    
                    <!-- Input Tanggal Selesai -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" class="form-control">
                    </div>
                </div>
                <div class="modal-footer p-3 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark"><i class="fa-solid fa-print me-1"></i> Cetak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
// Menyertakan layout footer
include "../layout/footer.php";
?>
