<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
$role = $_SESSION['role'] ?? '';

switch ($role) {
    case 'umkm':
        header("Location: dashboard/umkm.php");
        exit;

    case 'pembeli':
        header("Location: dashboard/pembeli.php");
        exit;

    case 'pengelola_kompos':
        header("Location: dashboard/pengelola_kompos.php");
        exit;

    case 'admin':
        header("Location: dashboard/admin.php");
        exit;

    default:
        session_destroy();
        header("Location: login.php");
        exit;
}