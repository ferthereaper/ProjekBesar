<?php
require_once __DIR__ . '/../../includes/functions.php';
wajib_peran('admin');
wajib_post('api/admin/lapak.php');

$aksi = (string) ($_POST['aksi'] ?? '');
$id = (int) ($_POST['id'] ?? 0); // id_pedagang

/* ---------- Hapus ---------- */
if ($aksi === 'hapus' && $id) {
    try {
        $pdo->beginTransaction();
        $st = $pdo->prepare('SELECT id_pengguna FROM pedagang WHERE id_pedagang = ? FOR UPDATE');
        $st->execute([$id]);
        $owner = $st->fetchColumn();

        // Urutan hapus mengikuti relasi (tabel di database tidak memakai ON DELETE CASCADE)
        $pdo->prepare('DELETE FROM pembayaran WHERE id_pesanan IN (SELECT id_pesanan FROM pesanan WHERE id_pedagang = ?)')->execute([$id]);
        $pdo->prepare('DELETE FROM item_pesanan WHERE id_pedagang = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM pesanan WHERE id_pedagang = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM menu WHERE id_pedagang = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM pedagang WHERE id_pedagang = ?')->execute([$id]);
        if ($owner) {
            $pdo->prepare('DELETE FROM pengguna WHERE id_pengguna = ? AND peran = ?')->execute([$owner, PERAN_DB['penjual']]);
        }
        $pdo->commit();
        flash_set('success', 'Lapak dan akun penjualnya dihapus.');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        error_log('lapak hapus: ' . $e->getMessage());
        flash_set('error', 'Gagal menghapus lapak.');
    }
    redirect('api/admin/lapak.php');
}

/* ---------- Simpan (tambah / edit) ---------- */
$in = [
    'nama_lapak'    => trim((string) ($_POST['nama_lapak'] ?? '')),
    'kategori'      => trim((string) ($_POST['kategori'] ?? '')),
    'no_telepon'    => trim((string) ($_POST['no_telepon'] ?? '')),
    'username'      => trim((string) ($_POST['username'] ?? '')),
    'email'         => strtolower(trim((string) ($_POST['email'] ?? ''))),
];
$password = (string) ($_POST['password'] ?? '');
$balik = 'api/admin/lapak_form.php' . ($id ? '?id=' . $id : '');

$errors = [];
$daftar_kategori = ['Makanan', 'Minuman', 'Camilan'];
$reserved_usernames = ['admin', 'administrator', 'root', 'superuser', 'kasir', 'system', 'guest', 'test'];

if ($in['nama_lapak'] === '' || mb_strlen($in['nama_lapak']) > 150) {
    $errors[] = 'Nama lapak wajib diisi (maks. 150 karakter).';
}
if (!in_array($in['kategori'], $daftar_kategori, true)) {
    $errors[] = 'Kategori lapak tidak valid.';
}
if (!preg_match('/^[0-9+\- ]{6,20}$/', $in['no_telepon'])) {
    $errors[] = 'No telepon tidak valid (6–20 karakter angka).';
}

if (!$id) {
    // 1. Validasi Username Penjual
    if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_.]{3,19}$/', $in['username'])
        || preg_match('/\.\.|__|\._|_\.|[._]$/', $in['username'])
        || in_array(strtolower($in['username']), $reserved_usernames, true)) {
        $errors[] = 'Username penjual harus 4–20 karakter, diawali huruf, hanya boleh huruf/angka/titik/garis bawah, serta tidak boleh memakai nama terlarang atau simbol berurutan/di akhir.';
    }

    // 2. Validasi Email Penjual
    if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)
        || strlen($in['email']) > 255
        || !preg_match('/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/', $in['email'])) {
        $errors[] = 'Email penjual tidak valid (gunakan domain lengkap, mis. nama@gmail.com).';
    }

    // 3. Validasi Password Penjual (wajib saat tambah baru)
    if (strlen($password) < 8 || strlen($password) > 64
        || preg_match('/\s/', $password)
        || !preg_match('/[a-z]/', $password)
        || !preg_match('/[A-Z]/', $password)
        || !preg_match('/\d/', $password)
        || !preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = 'Password penjual harus 8–64 karakter dan wajib mengandung huruf besar, huruf kecil, angka, serta simbol tanpa spasi.';
    }
} elseif ($password !== '') {
    // Validasi Password Baru (opsional saat edit, namun jika diisi wajib memenuhi aturan)
    if (strlen($password) < 8 || strlen($password) > 64
        || preg_match('/\s/', $password)
        || !preg_match('/[a-z]/', $password)
        || !preg_match('/[A-Z]/', $password)
        || !preg_match('/\d/', $password)
        || !preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = 'Password baru harus 8–64 karakter dan wajib mengandung huruf besar, huruf kecil, angka, serta simbol tanpa spasi.';
    }
}

if ($errors) {
    $_SESSION['old_lapak'] = $in;
    flash_set('error', implode(' ', $errors));
    redirect($balik);
}

try {
    $pdo->beginTransaction();

    if ($id) {
        $st = $pdo->prepare('SELECT l.owner_id FROM ' . SQL_LAPAK . ' l WHERE l.id = ?');
        $st->execute([$id]);
        $lama = $st->fetch();
        if (!$lama) {
            throw new RuntimeException('Lapak tidak ditemukan.');
        }
        $pdo->prepare(
            'UPDATE pedagang SET nama_tenant = ?, kategori_lapak = ?, nomor_telepon = ? WHERE id_pedagang = ?'
        )->execute([$in['nama_lapak'], $in['kategori'], $in['no_telepon'], $id]);

        if ($password !== '' && $lama['owner_id']) {
            $pdo->prepare('UPDATE pengguna SET kata_sandi = ? WHERE id_pengguna = ?')
                ->execute([password_hash($password, PASSWORD_DEFAULT), $lama['owner_id']]);
        }
        $pesan = 'Data lapak diperbarui.';
    } else {
        $cek = $pdo->prepare('SELECT 1 FROM pengguna WHERE LOWER(nama_pengguna) = LOWER(?) OR LOWER(email_pengguna) = LOWER(?)');
        $cek->execute([$in['username'], $in['email']]);
        if ($cek->fetchColumn()) {
            throw new RuntimeException('Username atau email penjual sudah digunakan.');
        }
        $st = $pdo->prepare(
            'INSERT INTO pengguna (nama_pengguna, email_pengguna, kata_sandi, nomor_telepon, peran) VALUES (?, ?, ?, ?, ?) RETURNING id_pengguna'
        );
        $st->execute([$in['username'], $in['email'], password_hash($password, PASSWORD_DEFAULT), $in['no_telepon'], PERAN_DB['penjual']]);
        $ownerId = (int) $st->fetchColumn();

        $st = $pdo->prepare(
            'INSERT INTO pedagang (id_pengguna, nama_tenant, kategori_lapak, nomor_telepon) VALUES (?, ?, ?, ?) RETURNING id_pedagang'
        );
        $st->execute([$ownerId, $in['nama_lapak'], $in['kategori'], $in['no_telepon']]);
        $st->fetchColumn();
        $pesan = 'Lapak dan akun penjual berhasil ditambahkan.';
    }

    $pdo->commit();
    flash_set('success', $pesan);
    redirect('api/admin/lapak.php');
} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    $_SESSION['old_lapak'] = $in;
    flash_set('error', $e->getMessage());
} catch (Throwable $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    error_log('lapak simpan: ' . $e->getMessage());
    $_SESSION['old_lapak'] = $in;
    flash_set('error', 'Gagal menyimpan data lapak.');
}
redirect($balik);