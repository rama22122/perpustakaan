<?php
// ==========================================
// Konfigurasi Database & Koneksi Sistem
// ==========================================

// Membuat class Database untuk membungkus pengaturan koneksi database (konsep OOP)
class Database {
    // Properti koneksi database privat (hanya bisa diakses di dalam class ini)
    private $host     = "localhost";      // Nama host database, biasanya localhost
    private $user     = "root";           // Username untuk masuk ke MySQL, bawaan XAMPP adalah root
    private $password = "";               // Password MySQL, bawaan XAMPP adalah kosong
    private $database = "perpustakaan";   // Nama database yang digunakan dalam aplikasi ini
    public $conn;                         // Properti publik untuk menyimpan objek koneksi aktif

    // Method Konstruktor: dipanggil otomatis ketika class Database di-instansiasi
    public function __construct() {
        // Membuat koneksi ke database MySQL menggunakan metode OOP mysqli
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->database);
        
        // Memeriksa apakah koneksi gagal dilakukan
        if ($this->conn->connect_error) {
            // Jika koneksi error, hentikan aplikasi (die) dan tampilkan pesan error-nya
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
        
        // Mengatur charset koneksi ke utf8mb4 agar mendukung semua karakter teks / simbol
        $this->conn->set_charset("utf8mb4");
        
        // Mengatur zona waktu default ke Waktu Indonesia Barat (WIB)
        date_default_timezone_set('Asia/Jakarta');
    }
}

// Membuat objek (instansiasi) baru dari class Database
$db = new Database();

// Menyalin objek koneksi ke variabel $conn agar lebih mudah digunakan di file lain (backward compatibility)
$conn = $db->conn;
?>