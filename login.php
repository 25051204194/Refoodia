<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/koneksi.php';

$pesan = "";
$jenis_pesan = "error";
$email = "";

// Pesan dari register / Google login
if (isset($_GET['register']) && $_GET['register'] === 'success') {
    $pesan = "Akun berhasil dibuat. Silakan login.";
    $jenis_pesan = "success";
}
if (!empty($_SESSION['flash_error'])) {
    $pesan = $_SESSION['flash_error'];
    $jenis_pesan = "error";
    unset($_SESSION['flash_error']);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === "" || $password === "") {
        $pesan = "Email dan password wajib diisi.";
        $jenis_pesan = "error";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id_user, nama, email, password, role
             FROM users WHERE email = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id_user, $nama, $email_db, $password_db, $role);

        if (mysqli_stmt_fetch($stmt) && password_verify($password, $password_db)) {
            session_regenerate_id(true);

            $_SESSION['id_user'] = $id_user;
            $_SESSION['nama']    = $nama;
            $_SESSION['email']   = $email_db;
            $_SESSION['role']    = $role;

                        mysqli_stmt_close($stmt);
            header("Location: " . ($role === 'admin' ? "dashboard/admin.php" : "dashboard.php"));
            exit;
        }

        $pesan = "Email atau password salah.";
        $jenis_pesan = "error";
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ref👀dia</title>
    <link rel="stylesheet" href="assets/css/auth-neo.css">
</head>
<body>

<div class="auth-container">

    <div class="auth-illustration">
        <div class="brand">
            <span class="brand-icon">♻</span>
            <span>Ref<span class="eyes">👀</span>dia</span>
        </div>

        <div class="illustration-content">
            <span class="food-icon">🍃</span>
            <h1>Welcome<br>Back!</h1>
            <p>
                Setiap makanan memiliki nilai. Mari lanjutkan langkah kecil
                untuk mengurangi limbah makanan dan menciptakan masa depan
                yang lebih baik.
            </p>
        </div>

        <div class="illustration-footer">
            A little action, a better future.
        </div>
    </div>

    <div class="auth-form-section">
        <div class="form-wrapper">

            <div class="mobile-brand">♻ Ref<span class="eyes">👀</span>dia</div>

            <div class="form-heading">
                <span class="eyebrow">WELCOME TO REF👀DIA</span>
                <h2>Login Akun</h2>
                <p>Masukkan email dan password untuk melanjutkan.</p>
            </div>

            <?php if ($pesan !== ''): ?>
                <div class="alert <?= $jenis_pesan ?>">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email"
                           placeholder="contoh@email.com"
                           value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn-register">
                    Login Sekarang <span>→</span>
                </button>
            </form>

            <div class="divider"><span>atau</span></div>

            <a href="google_login.php" class="google-login">
                <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.6 5.9c4.5-4.1 7-10.2 7-17.6z"/>
                    <path fill="#FBBC05" d="M10.5 28.7c-.5-1.4-.8-3-.8-4.7s.3-3.2.8-4.7l-7.9-6.1C.9 16.4 0 20.1 0 24s.9 7.6 2.6 10.8l7.9-6.1z"/>
                    <path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.6-5.9c-2.1 1.4-4.9 2.3-8.3 2.3-6.3 0-11.6-4.1-13.5-9.8l-7.9 6.1C6.5 42.6 14.6 48 24 48z"/>
                </svg>
                Login dengan Google
            </a>

            <p class="login-link">
    Belum memiliki akun?
    <a href="register.php">Daftar sekarang</a>
</p>

        </div>
    </div>

</div>

</body>
</html>