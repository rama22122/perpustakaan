<?php
// Memulai session PHP untuk menyimpan data login pengguna
session_start();

// Menyertakan file koneksi database agar dapat menggunakan variabel $conn
include "config/koneksi.php";

// Memeriksa apakah tombol login dengan name='login' sudah ditekan/dikirimkan
if(isset($_POST['login'])){
    // Membersihkan input username dari karakter aneh untuk menghindari SQL Injection
    $username = $conn->real_escape_string($_POST['username']);
    
    // Mengamankan password dengan enkripsi MD5 (mencocokkan hash yang ada di database)
    $password = md5($_POST['password']);

    // Melakukan query pencarian ke tabel admin berdasarkan username dan password yang sesuai
    $login = $conn->query("
        SELECT * FROM admin 
        WHERE username='$username'
        AND password='$password'
    ");

    // Memeriksa apakah query berhasil dan ada baris data yang ditemukan (user terdaftar)
    if($login && $login->num_rows > 0){
        // Mengambil data hasil query dalam bentuk array asosiatif
        $data = $login->fetch_assoc();

        // Menyimpan data penting ke dalam session untuk mengenali status login di halaman lain
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['id_anggota'] = $data['id_anggota'];

        // Mengarahkan (redirect) pengguna ke halaman utama (dashboard.php) setelah sukses login
        header("Location: dashboard.php");
        exit;
    } else {
        // Jika username atau password tidak cocok, tampilkan notifikasi alert JavaScript
        echo "<script>
        alert('Username atau Password Salah');
        window.location='login.php';
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Library</title>
    <!-- Google Fonts: Menggunakan font Outfit untuk tampilan yang modern -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS: Framework desain antarmuka -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome CSS: Pustaka ikon-ikon visual -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body {
            /* Latar belakang dengan gradasi warna gelap mewah */
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            color: #f8fafc;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            /* Efek glassmorphism transparan kabur di latar belakang */
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 400px;
            padding: 30px;
        }

        .brand-logo {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 20px auto;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.35);
        }

        .form-control {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 10px;
            padding: 12px 16px;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
            color: white;
        }

        .form-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #94a3b8;
            margin-bottom: 6px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.4);
        }

        .text-muted-custom {
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="login-card text-center">
    <h3 class="fw-bold mb-4">PERPUSTAKAAN</h3>
    
    <!-- Form Login Utama dengan metode POST -->
    <form method="POST">
        <!-- Input Username -->
        <div class="mb-3 text-start">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Ketik username Anda..." required autocomplete="off" autofocus>
        </div>
        
        <!-- Input Password -->
        <div class="mb-4 text-start">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Ketik password Anda..." required>
        </div>
        
        <!-- Tombol submit Login -->
        <button type="submit" name="login" class="btn btn-primary w-100 mb-3"><i class="fa-solid fa-right-to-bracket me-1"></i> Masuk Ke Sistem</button>
    </form>
</div>

<!-- Bootstrap 5 JavaScript Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>