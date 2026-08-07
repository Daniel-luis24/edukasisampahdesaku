<?php
// koneksi.php (Simpan di folder utama/root)
$host = "localhost";
$user = "root"; // Ubah ini saat di hosting
$pass = "";     // Ubah ini saat di hosting
$db   = "db_desa_sehat"; // Ubah ini saat di hosting

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>