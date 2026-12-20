
<?php
// users/index.php

session_start();
require_once '../config/koneksi.php';

// Proteksi halaman: pengguna harus login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_name = $_SESSION['user_name'] ?? 'Pengguna';
$user_email = $_SESSION['user_email'] ?? '-';

// Menghitung total pengguna terdaftar
$query_total = "SELECT COUNT(*) AS total FROM users";
$result_total = mysqli_query($conn, $query_total);

if (!$result_total) {
    die("Query total user gagal: " . mysqli_error($conn));
}

$data_total = mysqli_fetch_assoc($result_total);
$total_user = $data_total['total'];

// Mengambil 3 pengguna terakhir yang mendaftar
$query_terbaru = "
    SELECT id, name, email
    FROM users
    ORDER BY id DESC
    LIMIT 3
";

$result_terbaru = mysqli_query($conn, $query_terbaru);

if (!$result_terbaru) {
    die("Query pengguna terbaru gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="brand">PWeb Akademik</a>

    <div>
        <span style="color:#cce0f5;font-size:14px">
            Halo, <?= htmlspecialchars($user_name) ?>
        </span>

        <a href="dataUser.php">Data Users</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">

    <!-- Informasi pengguna yang login -->
    <div class="table-wrapper">
        <h2 style="color:#1F4E79;margin-bottom:15px">
            Selamat Datang, <?= htmlspecialchars($user_name) ?>!
        </h2>

        <p>
            Anda telah berhasil login sebagai:
            <strong><?= htmlspecialchars($user_email) ?></strong>
        </p>

        <br>

        <a href="dataUser.php"
           class="btn btn-primary"
           style="display:inline-block;width:auto">
            Lihat Data Users
        </a>
    </div>

    <br>

    <!-- Statistik jumlah pengguna -->
    <div class="table-wrapper">
        <h2 style="color:#1F4E79;margin-bottom:15px">
            Statistik Pengguna
        </h2>

        <p>Total Pengguna Terdaftar:</p>

        <h1 style="color:#2E75B6;font-size:36px;margin-top:10px">
            <?= $total_user ?>
        </h1>
    </div>

    <br>

    <!-- Tiga pengguna terakhir -->
    <div class="table-wrapper">
        <h2 style="color:#1F4E79;margin-bottom:15px">
            3 Pengguna Terakhir Mendaftar
        </h2>

        <?php if (mysqli_num_rows($result_terbaru) > 0): ?>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>

                    <?php while ($user = mysqli_fetch_assoc($result_terbaru)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        <?php else: ?>

            <p style="text-align:center;color:#888">
                Belum ada pengguna terdaftar.
            </p>

        <?php endif; ?>
    </div>

</div>

<script src="../assets/js/script.js"></script>

</body>
</html>
