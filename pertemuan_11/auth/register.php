
<?php
session_start();
require_once '../config/koneksi.php';

$error = '';
$success = '';

$name = '';
$email = '';
$address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirm = $_POST['konfirm_password'] ?? '';
    $address = trim($_POST['address'] ?? '');

    // Validasi semua field
    if ($name === '' || $email === '' || $password === '' || $address === '') {
        $error = 'Semua field wajib diisi!';

    // Validasi nama minimal 3 dan maksimal 50 karakter
    } elseif (strlen($name) < 3 || strlen($name) > 50) {
        $error = 'Nama harus 3 sampai 50 karakter!';

    // Validasi format email
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';

    // Validasi password minimal 8 karakter
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter!';

    // Validasi password harus mengandung huruf dan angka
    } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $error = 'Password harus mengandung huruf dan angka!';

    // Validasi konfirmasi password
    } elseif ($password !== $konfirm) {
        $error = 'Konfirmasi password tidak cocok!';

    } else {

        // Cek apakah email sudah terdaftar
        $cek = mysqli_prepare($conn,
            "SELECT id FROM users WHERE email = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {
            $error = 'Email sudah terdaftar!';

        } else {

            // Mengamankan password dengan hash
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Menyimpan data ke database
            $sql = "INSERT INTO users (name, email, password, address)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $name,
                $email,
                $password_hash,
                $address
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash_message'] = 'Registrasi berhasil! Silakan login.';
                header('Location: login.php');
                exit;
                }
             else {
                $error = 'Registrasi gagal: ' . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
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

    <title>Registrasi - PWeb Akademik</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav class="navbar">
    <a href="../index.php" class="brand">PWeb Akademik</a>

    <div>
        <a href="login.php">Login</a>
        <a href="register.php">Daftar</a>
    </div>
</nav>

<div class="form-card">

    <h2>Daftar Akun</h2>

    <!-- Pesan error -->
    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Pesan berhasil -->
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="POST">

        <!-- Nama Lengkap -->
        <div class="form-group">
            <label for="name">Nama Lengkap</label>

            <input
                type="text"
                id="name"
                name="name"
                placeholder="Masukkan nama lengkap"
                value="<?= htmlspecialchars($name) ?>"
            >
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Alamat Email</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="contoh@email.com"
                value="<?= htmlspecialchars($email) ?>"
            >
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">Password</label>

            <div style="position:relative">

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter, huruf dan angka"
                >

                <span
                    id="togglePwd"
                    onclick="togglePassword('password','togglePwd')"
                    style="position:absolute;right:12px;top:12px;cursor:pointer"
                >👁️</span>

            </div>
        </div>

        <!-- Konfirmasi Password -->
        <div class="form-group">
            <label for="konfirm_password">Konfirmasi Password</label>

            <div style="position:relative">

                <input
                    type="password"
                    id="konfirm_password"
                    name="konfirm_password"
                    placeholder="Ulangi password"
                >

                <span
                    id="togglePwdKonf"
                    onclick="togglePassword('konfirm_password','togglePwdKonf')"
                    style="position:absolute;right:12px;top:12px;cursor:pointer"
                >👁️</span>

            </div>
        </div>

        <!-- Alamat -->
        <div class="form-group">
            <label for="address">Alamat Lengkap</label>

            <textarea
                id="address"
                name="address"
                rows="3"
                placeholder="Jl. Contoh No.1, Kota"
            ><?= htmlspecialchars($address) ?></textarea>
        </div>

        <!-- Tombol Daftar -->
        <button type="submit" class="btn btn-primary">
            Daftar Sekarang
        </button>

    </form>

    <p class="text-center" style="margin-top:20px">
        Sudah punya akun?

        <a href="login.php" class="link-secondary">
            Login di sini
        </a>
    </p>

</div>

<script src="../assets/js/script.js"></script>

</body>
</html>