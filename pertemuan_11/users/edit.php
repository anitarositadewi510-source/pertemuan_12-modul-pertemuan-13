
<?php
session_start();
require_once '../config/koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Ambil ID
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: dataUser.php');
    exit;
}

// Ambil data user
$stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    header('Location: dataUser.php?msg=not_found');
    exit;
}

// Cek hak akses pengguna
if ((int)$user['id'] !== (int)$_SESSION['user_id']) {
    header('Location: dataUser.php?msg=denied');
    exit;
}

$error = '';
$success = '';

$name = $user['name'];
$email = $user['email'];
$address = $user['address'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $passwordBaru = $_POST['password_baru'] ?? '';

    // VALIDASI SERVER-SIDE
    if ($name === '' || $email === '' || $address === '') {
        $error = 'Semua data wajib diisi!';

    } elseif (strlen($name) < 3) {
        $error = 'Nama minimal harus 3 karakter!';

    } elseif (strlen($name) > 100) {
        $error = 'Nama maksimal 100 karakter!';

    } elseif (strlen($address) < 10) {
        $error = 'Alamat minimal harus 10 karakter!';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';

    } else {

        // Cek email duplikat
        $cek = mysqli_prepare(
            $conn,
            'SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1'
        );

        mysqli_stmt_bind_param($cek, 'si', $email, $id);
        mysqli_stmt_execute($cek);

        $cekResult = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($cekResult) > 0) {
            $error = 'Email sudah digunakan pengguna lain!';

        } else {

            if ($passwordBaru !== '') {

                $passwordHash = password_hash(
                    $passwordBaru,
                    PASSWORD_DEFAULT
                );

                $sql = 'UPDATE users
                        SET name = ?, email = ?, address = ?, password = ?
                        WHERE id = ?';

                $updt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $updt,
                    'ssssi',
                    $name,
                    $email,
                    $address,
                    $passwordHash,
                    $id
                );

            } else {

                $sql = 'UPDATE users
                        SET name = ?, email = ?, address = ?
                        WHERE id = ?';

                $updt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $updt,
                    'sssi',
                    $name,
                    $email,
                    $address,
                    $id
                );
            }

            if (mysqli_stmt_execute($updt)) {
                $success = 'Data pengguna berhasil diperbarui!';

                $user['name'] = $name;
                $user['email'] = $email;
                $user['address'] = $address;

            } else {
                $error = 'Gagal memperbarui data.';
            }

            mysqli_stmt_close($updt);
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav class="navbar">
    <a href="../index.php" class="brand">PWeb Akademik</a>

    <div>
        <a href="dataUser.php">Kembali</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="form-card">

    <h2>Edit Data Pengguna</h2>

    <p style="text-align:center;color:#666;font-size:13px;margin-bottom:20px">
        ID Pengguna: <strong>#<?= $user['id'] ?></strong>
    </p>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form
        action="edit.php?id=<?= $user['id'] ?>"
        method="POST"
        onsubmit="return validasiEdit()"
    >

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                value="<?= htmlspecialchars($name) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($email) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="address">Alamat Lengkap</label>
            <textarea
                id="address"
                name="address"
                rows="3"
                required
            ><?= htmlspecialchars($address) ?></textarea>
        </div>

        <div class="form-group">
            <label for="password_baru">Password Baru</label>
            <input
                type="password"
                id="password_baru"
                name="password_baru"
                placeholder="Kosongkan jika tidak ingin mengganti password"
            >

            <small style="color:#777">
                Jika kosong, password lama tetap digunakan.
            </small>
        </div>

        <div style="display:flex;gap:10px;margin-top:10px">

            <button type="submit" class="btn btn-primary" style="flex:1">
                Simpan Perubahan
            </button>

            <a href="dataUser.php"
               class="btn"
               style="flex:1;text-align:center;background:#6c757d;color:white">
                Batal
            </a>

        </div>

    </form>

</div>

<script src="../assets/js/script.js"></script>

</body>
</html>
