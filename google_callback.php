<?php
session_start();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/google_config.php';
require_once __DIR__ . '/config/koneksi.php';

function gagal(string $pesan): void {
    $_SESSION['flash_error'] = $pesan;
    header("Location: login.php");
    exit;
}

if (isset($_GET['error'])) {
    gagal("Login Google dibatalkan.");
}

if (
    !isset($_GET['state'], $_SESSION['google_state']) ||
    !hash_equals($_SESSION['google_state'], $_GET['state'])
) {
    gagal("Permintaan login tidak valid. Silakan coba lagi.");
}
unset($_SESSION['google_state']);

if (!isset($_GET['code'])) {
    gagal("Kode autentikasi tidak ditemukan.");
}

$client = new Google\Client();
$client->setClientId(GOOGLE_CLIENT_ID);
$client->setClientSecret(GOOGLE_CLIENT_SECRET);
$client->setRedirectUri(GOOGLE_REDIRECT_URI);

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
if (isset($token['error'])) {
    gagal("Gagal mendapatkan token Google.");
}

$payload = $client->verifyIdToken($token['id_token'] ?? '');
if (
    !$payload ||
    empty($payload['email']) ||
    ($payload['email_verified'] ?? false) !== true
) {
    gagal("Akun Google tidak valid atau email belum terverifikasi.");
}

$email_google = $payload['email'];
$nama_google  = $payload['name'] ?? explode('@', $email_google)[0];

$stmt = mysqli_prepare($conn,
    "SELECT id_user, nama, email, role FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email_google);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id_user, $nama, $email, $role);
$ditemukan = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$role_valid = ['umkm', 'pembeli', 'pengelola_kompos'];

if (!$ditemukan) {
    $role_baru = $_SESSION['google_role'] ?? '';
    unset($_SESSION['google_role']);

    if (!in_array($role_baru, $role_valid, true)) {
        gagal("Email Google belum terdaftar. Silakan daftar terlebih dahulu.");
    }

    $password_acak = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
    $kosong = '';

    $ins = mysqli_prepare($conn,
        "INSERT INTO users (nama, email, password, role, no_telepon, alamat)
         VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($ins, "ssssss",
        $nama_google, $email_google, $password_acak, $role_baru, $kosong, $kosong);

    if (!mysqli_stmt_execute($ins)) {
        gagal("Gagal membuat akun dengan Google. Silakan coba lagi.");
    }

    $id_user = mysqli_insert_id($conn);
    $nama    = $nama_google;
    $email   = $email_google;
    $role    = $role_baru;
    mysqli_stmt_close($ins);
}

unset($_SESSION['google_role']);

if (!in_array($role, $role_valid, true)) {
    gagal("Role akun tidak valid.");
}

session_regenerate_id(true);
$_SESSION['id_user'] = $id_user;
$_SESSION['nama']    = $nama;
$_SESSION['email']   = $email;
$_SESSION['role']    = $role;

header("Location: dashboard.php");
exit;