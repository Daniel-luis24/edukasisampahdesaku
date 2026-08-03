<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_desa_sehat";

// KUNCI UTAMA: Nama variabelnya harus '$koneksi' menggunakan huruf kecil semua!
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi ke MySQL error
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>