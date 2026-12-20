
<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$msg = $_GET['msg'] ?? '';

$sql = "SELECT * FROM users
        WHERE is_deleted = 1
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Arsip User</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px 20px;
            color: #1e293b;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            margin-top: 0;
            font-size: 26px;
            color: #1e293b;
        }

        .deskripsi {
            color: #64748b;
            margin-bottom: 25px;
        }

        .kembali {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .kembali:hover {
            background: #1d4ed8;
        }

        .pesan {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #1e3a5f;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .pulihkan {
            display: inline-block;
            background: #16a34a;
            color: white;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 6px;
        }

        .pulihkan:hover {
            background: #15803d;
        }

        .kosong {
            text-align: center;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .container {
                padding: 18px;
            }

            table {
                font-size: 13px;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Data Arsip User</h2>
    <p class="deskripsi">
        Kelola data pengguna yang telah diarsipkan.
    </p>

    <?php if ($msg === 'restored'): ?>
        <div class="pesan">Data berhasil dipulihkan!</div>
    <?php elseif ($msg === 'error'): ?>
        <div class="pesan" style="background:#fee2e2;color:#991b1b;">
            Gagal memulihkan data.
        </div>
    <?php endif; ?>

    <a href="dataUser.php" class="kembali">
        Kembali ke Data User
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; ?>

                <?php while ($user = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['address']) ?></td>
                        <td>
                            <a
                                href="pulihkan.php?id=<?= $user['id'] ?>"
                                class="pulihkan"
                                onclick="return confirm('Pulihkan data ini?')"
                            >
                                Pulihkan
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <tr>
                    <td colspan="5" class="kosong">
                        Belum ada data arsip.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
