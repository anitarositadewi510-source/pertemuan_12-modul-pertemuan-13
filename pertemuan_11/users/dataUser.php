
<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$msg = $_GET['msg'] ?? '';
$keyword = $_GET['keyword'] ?? '';

if ($keyword !== '') {
    $sql = "SELECT * FROM users
            WHERE is_deleted = 0
            AND (name LIKE ? OR email LIKE ?)
            ORDER BY id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    $search = "%" . $keyword . "%";
    mysqli_stmt_bind_param($stmt, "ss", $search, $search);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM users
            WHERE is_deleted = 0
            ORDER BY id DESC";

    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>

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
            max-width: 1100px;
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

        .pesan {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .sukses {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .form-cari {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        input {
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            min-width: 220px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-cari {
            background: #2563eb;
            color: white;
        }

        .btn-reset {
            background: #64748b;
            color: white;
        }

        .btn-arsip {
            background: #1e3a5f;
            color: white;
        }

        .btn-detail {
            background: #0ea5e9;
            color: white;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
        }

        .btn-hapus {
            background: #dc2626;
            color: white;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .table-wrapper {
            overflow-x: auto;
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

        .aksi {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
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

    <h2>Data User</h2>
    <p class="deskripsi">
        Kelola data pengguna yang terdaftar.
    </p>

    
<?php if ($msg === 'deleted'): ?>
    <div class="pesan sukses">
        Data berhasil diarsipkan.
    </div>
<?php elseif ($msg === 'restored'): ?>
    <div class="pesan sukses">
        Data berhasil dipulihkan.
    </div>
<?php elseif ($msg === 'error'): ?>
    <div class="pesan error">
        Terjadi kesalahan.
    </div>
<?php elseif ($msg === 'not_found'): ?>
    <div class="pesan error">
        Data tidak ditemukan atau sudah diarsipkan.
    </div>
<?php elseif ($msg === 'denied'): ?>
    <div class="pesan error">
        Akses ditolak! Kamu hanya boleh menghapus data milik sendiri.
    </div>
<?php endif; ?>
    <div class="toolbar">

        <form method="GET" class="form-cari">
            <input
                type="text"
                name="keyword"
                placeholder="Cari nama atau email..."
                value="<?= htmlspecialchars($keyword) ?>"
            >

            <button type="submit" class="btn btn-cari">
                Cari
            </button>

            <a href="dataUser.php" class="btn btn-reset">
                Reset
            </a>
        </form>

        <a href="arsip.php" class="btn btn-arsip">
            Lihat Arsip
        </a>

    </div>

    <div class="table-wrapper">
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

                            <td>
                                <?= htmlspecialchars($user['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['address']) ?>
                            </td>

                            <td>
                                <div class="aksi">

                                    <a
                                        href="detail.php?id=<?= $user['id'] ?>"
                                        class="btn btn-detail"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="edit.php?id=<?= $user['id'] ?>"
                                        class="btn btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="hapus.php?id=<?= $user['id'] ?>"
                                        class="btn btn-hapus"
                                        onclick="return confirm('Yakin ingin mengarsipkan data ini?')"
                                    >
                                        Hapus
                                    </a>

                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="5" class="kosong">
                            Tidak ada data user.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
