<?php
session_start();
require_once 'config/koneksi.php';

$role_valid = ["umkm", "pembeli", "pengelola_kompos"];

$role_label = [
    "umkm"             => ["🏪", "UMKM"],
    "pembeli"          => ["🛒", "Pembeli"],
    "pengelola_kompos" => ["🌱", "Pengelola Kompos"],
];

// Role boleh kosong saat pertama membuka halaman
$role = $_POST['role'] ?? $_GET['role'] ?? '';

if (!in_array($role, $role_valid, true)) {
    $role = '';
}

$pesan = "";
$jenis_pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama       = trim($_POST["nama"] ?? '');
    $email      = trim($_POST["email"] ?? '');
    $telepon    = trim($_POST["no_telepon"] ?? '');
    $alamat     = trim($_POST["alamat"] ?? '');
    $password   = $_POST["password"] ?? '';
    $konfirmasi = $_POST["konfirmasi_password"] ?? '';

    // Validasi pilihan role
    if (!in_array($role, $role_valid, true)) {
        $pesan = "Silakan pilih peran terlebih dahulu.";
        $jenis_pesan = "error";

    } elseif ($nama === '' || $email === '' || $password === '') {
        $pesan = "Mohon lengkapi semua data wajib.";
        $jenis_pesan = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
        $jenis_pesan = "error";

    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
        $jenis_pesan = "error";

    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok.";
        $jenis_pesan = "error";

    } else {

        $cek = mysqli_prepare(
            $conn,
            "SELECT id_user FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {

            $pesan = "Email sudah terdaftar. Gunakan email lain.";
            $jenis_pesan = "error";

        } else {

            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $query = mysqli_prepare(
                $conn,
                "INSERT INTO users
                (nama, email, password, role, no_telepon, alamat)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $query,
                "ssssss",
                $nama,
                $email,
                $password_hash,
                $role,
                $telepon,
                $alamat
            );

            if (mysqli_stmt_execute($query)) {

                header("Location: login.php?register=success");
                exit;

            } else {

                $pesan = "Registrasi gagal. Silakan coba kembali.";
                $jenis_pesan = "error";
            }

            mysqli_stmt_close($query);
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
    <title>Register - Ref👀dia</title>

    <link rel="stylesheet" href="assets/css/auth-neo.css">
</head>

<body>

<div class="auth-container">

    <!-- BAGIAN ILUSTRASI -->
    <div class="auth-illustration">

        <div class="brand">
            <span class="brand-icon">♻</span>
            <span>Ref<span class="eyes">👀</span>dia</span>
        </div>

        <div class="illustration-content">

            <span class="food-icon">
                <?= $role !== '' ? $role_label[$role][0] : '♻' ?>
            </span>

            <h1>Good Food.<br>Less Waste.</h1>

            <p>
                Bergabunglah bersama Refoodia untuk menyelamatkan makanan,
                mendukung UMKM, dan menciptakan lingkungan yang lebih berkelanjutan.
            </p>

        </div>

        <div class="illustration-footer">
            A little action, a better future.
        </div>

    </div>


    <!-- BAGIAN FORM REGISTER -->
    <div class="auth-form-section">

        <div class="form-wrapper">

            <div class="mobile-brand">
                ♻ Ref<span class="eyes">👀</span>dia
            </div>

            <div class="form-heading">

                <span class="eyebrow">JOIN OUR COMMUNITY</span>

                <h2>Buat Akun Baru</h2>

                <p>
                    Isi data berikut untuk mulai menggunakan Refoodia.
                </p>

            </div>


            <!-- PESAN VALIDASI -->
            <?php if (!empty($pesan)): ?>

                <div class="alert <?= $jenis_pesan ?>">
                    <?= htmlspecialchars($pesan) ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="register.php">

                <!-- PILIHAN ROLE -->
                <div class="role-select"
                     role="radiogroup"
                     aria-label="Daftar sebagai">

                    <span class="role-select-label">
                        Daftar sebagai
                    </span>

                    <div class="role-options">

                        <?php foreach ($role_label as $kunci => $label): ?>

                            <label class="role-option">

                                <input
                                    type="radio"
                                    name="role"
                                    value="<?= htmlspecialchars($kunci) ?>"
                                    <?= $role === $kunci ? 'checked' : '' ?>
                                    <?= $kunci === 'umkm' ? 'required' : '' ?>
                                >

                                <span>
                                    <?= $label[0] ?>
                                    <?= htmlspecialchars($label[1]) ?>
                                </span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                </div>


                <!-- NAMA -->
                <div class="form-group">

                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                        required
                    >

                </div>


                <!-- EMAIL -->
                <div class="form-group">

                    <label for="email">Alamat Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="contoh@email.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                    >

                </div>


                <!-- TELEPON -->
                <div class="form-group">

                    <label for="no_telepon">Nomor Telepon</label>

                    <input
                        type="tel"
                        id="no_telepon"
                        name="no_telepon"
                        placeholder="Masukkan nomor telepon"
                        value="<?= htmlspecialchars($_POST['no_telepon'] ?? '') ?>"
                    >

                </div>


                <!-- ALAMAT -->
                <div class="form-group">

                    <label for="alamat">Alamat</label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="2"
                        placeholder="Masukkan alamat lengkap"
                    ><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>

                </div>


                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >

                </div>


                <!-- KONFIRMASI PASSWORD -->
                <div class="form-group">

                    <label for="konfirmasi_password">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="konfirmasi_password"
                        name="konfirmasi_password"
                        placeholder="Masukkan ulang password"
                        required
                    >

                </div>


                <!-- TOMBOL DAFTAR -->
                <button type="submit" class="btn-register">

                    Buat Akun <span>→</span>

                </button>

            </form>


            <div class="divider">
                <span>atau</span>
            </div>


            <a
                href="google_login.php<?= $role !== '' ? '?role=' . urlencode($role) : '' ?>"
                class="google-login"
            >

                <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">

                    <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"/>

                    <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.6 5.9c4.5-4.1 7-10.2 7-17.6z"/>

                    <path fill="#FBBC05" d="M10.5 28.7c-.5-1.4-.8-3-.8-4.7s.3-3.2.8-4.7l-7.9-6.1C.9 16.4 0 20.1 0 24s.9 7.6 2.6 10.8l7.9-6.1z"/>

                    <path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.6-5.9c-2.1 1.4-4.9 2.3-8.3 2.3-6.3 0-11.6-4.1-13.5-9.8l-7.9 6.1C6.5 42.6 14.6 48 24 48z"/>

                </svg>

                Daftar dengan Google

            </a>


            <p class="login-link">

                Sudah memiliki akun?

                <a href="login.php">Login sekarang</a>

            </p>

        </div>

    </div>

</div>

</body>
</html>
