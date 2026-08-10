<?php
session_start();
$_SESSION['id_user'] = 'USR0001';
$_SESSION['role'] = 'admin';
$_SESSION['id_anggota'] = '';

$_GET['tgl_mulai'] = '';
$_GET['tgl_selesai'] = '';

// Include the script
include 'cetak_transaksi.php';
?>
