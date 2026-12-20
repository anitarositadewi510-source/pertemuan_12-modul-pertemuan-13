
<?php
session_start();
require_once '../config/koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Ambil ID dari URL
$id = (int)($_GET['id'] ?? 0);

// Validasi ID
if ($id <= 0) {
    header('Location: dataUser.php?msg=error');
    exit;
}

// LATIHAN 4: Cek hak akses pengguna
if ($id !== (int)$_SESSION['user_id']) {
    header('Location: dataUser.php?msg=denied');
    exit;
}

// Soft Delete
$sql = "UPDATE users
        SET is_deleted = 1
        WHERE id = ? AND is_deleted = 0";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    header('Location: dataUser.php?msg=error');
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    header('Location: dataUser.php?msg=deleted');
    exit;
}

mysqli_stmt_close($stmt);
header('Location: dataUser.php?msg=not_found');
exit;
?>
