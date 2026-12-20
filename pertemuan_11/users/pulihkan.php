
<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: arsip.php');
    exit;
}

$sql = "UPDATE users
        SET is_deleted = 0
        WHERE id = ? AND is_deleted = 1";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    header('Location: arsip.php?msg=error');
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    header('Location: dataUser.php?msg=restored');
    exit;
}

mysqli_stmt_close($stmt);
header('Location: arsip.php?msg=error');
exit;
?>
