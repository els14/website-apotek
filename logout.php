<?php
// Menginisialisasi session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Menghapus semua variabel global session internal
$_SESSION = array();

// Menghancurkan session cookie pelacak sistem
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Menghancurkan status session di server
session_destroy();

// Redirect otomatis kembali ke halaman utama dashboard index
header("Location: index.php");
exit();
?>