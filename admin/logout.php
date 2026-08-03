<?php
session_start();

// Menghapus semua data session aktif
$_SESSION = array();

// Menghancurkan session secara total di server
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Mengarahkan kembali admin ke halaman login awal
header("Location: login.php");
exit;
?>