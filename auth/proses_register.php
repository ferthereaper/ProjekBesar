<?php
require_once __DIR__ . '/../includes/functions.php';

wajib_post('auth/register.php');

$username   = trim((string) ($_POST['username'] ?? ''));
$email      = strtolower(trim((string) ($_POST['email'] ?? '')));
$password   = (string) ($_POST['password'] ?? '');
$konfirmasi = (string) ($_POST['konfirmasi'] ?? '');

$reserved_usernames = ['admin', 'administrator', 'root', 'superuser', 'kasir', 'system', 'guest', 'test'];
$errors = [];

// 1. Validasi Username
if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_.]{3,19}$/', $username)
    || preg_match('/\.\.|__|\._|_\.|[._]$/', $username)
    || in_array(strtolower($username), $reserved_usernames, true)) {
    $errors[] = 'Username harus 4–20 karakter, diawali huruf, hanya boleh huruf/angka/titik/garis bawah, serta tidak boleh memakai nama terlarang atau simbol berurutan/di akhir.';
}

// 2. Validasi Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen($email) > 255
    || !preg_match('/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/', $email)) {
    $errors[] = 'Format email tidak valid (gunakan domain lengkap, mis. nama@gmail.com).';
}

// 3. Validasi Password
if (strlen($password) < 8 || strlen($password) > 64
    || preg_match('/\s/', $password)
    || !preg_match('/[a-z]/', $password)
    || !preg_match('/[A-Z]/', $password)
    || !preg_match('/\d/', $password)
    || !preg_match('/[^A-Za-z0-9]/', $password)) {
    $errors[] = 'Password harus 8–64 karakter dan wajib mengandung huruf besar, huruf kecil, angka, serta simbol tanpa spasi.';
}

// 4. Validasi Konfirmasi Password
if ($password !== $konfirmasi) {
    $errors[] = 'Konfirmasi password tidak cocok.';
}

if ($errors) {
    $_SESSION['old_register'] = ['username' => $username, 'email' => $email];
    flash_set('error', implode(' ', $errors));
    redirect('auth/register.php');
}

try {
    $cek = $pdo->prepare('SELECT 1 FROM pengguna WHERE LOWER(nama_pengguna) = LOWER(?) OR LOWER(email_pengguna) = LOWER(?)');
    $cek->execute([$username, $email]);
    if ($cek->fetchColumn()) {
        $_SESSION['old_register'] = ['username' => $username, 'email' => $email];
        flash_set('error', 'Username atau email sudah digunakan.');
        redirect('auth/register.php');
    }

    $pdo->prepare('INSERT INTO pengguna (nama_pengguna, email_pengguna, kata_sandi, peran) VALUES (?, ?, ?, ?)')
        ->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), PERAN_DB['pembeli']]);

    flash_set('success', 'Akun berhasil dibuat. Silakan login.');
    redirect('auth/login.php');
} catch (PDOException $e) {
    error_log('Register: ' . $e->getMessage());
    $_SESSION['old_register'] = ['username' => $username, 'email' => $email];
    flash_set('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
    redirect('auth/register.php');
}