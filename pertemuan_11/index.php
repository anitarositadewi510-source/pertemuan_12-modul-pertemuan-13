
<?php
// Halaman utama PWeb Akademik

session_start();

// Jika belum login, arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

// Jika sudah login, arahkan ke daftar user
header("Location: users/dataUser.php");
exit;
?>
