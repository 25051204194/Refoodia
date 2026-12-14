<?php
session_start();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/google_config.php';

$role_valid = ['umkm', 'pembeli', 'pengelola_kompos'];
$role = $_GET['role'] ?? '';

if (in_array($role, $role_valid, true)) {
    $_SESSION['google_role'] = $role;
} else {
    unset($_SESSION['google_role']);
}

$client = new Google\Client();
$client->setClientId(GOOGLE_CLIENT_ID);
$client->setClientSecret(GOOGLE_CLIENT_SECRET);
$client->setRedirectUri(GOOGLE_REDIRECT_URI);
$client->addScope(['email', 'profile', 'openid']);
$client->setPrompt('select_account');

$state = bin2hex(random_bytes(16));
$_SESSION['google_state'] = $state;
$client->setState($state);

header('Location: ' . $client->createAuthUrl());
exit;