<?php
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Form Lapak';
$tab_aktif = 'tambah';
require __DIR__ . '/../../includes/init_admin.php';

$lapak = [
    'id' => '', 'nama_lapak' => '', 'kategori' => '', 'no_telepon' => '',
    'username' => '', 'email' => '',
];
$edit = false;
if (isset($_GET['id'])) {
    $st = $pdo->prepare('SELECT l.* FROM ' . SQL_LAPAK . ' l WHERE l.id = ?');
    $st->execute([(int) $_GET['id']]);
    if ($data = $st->fetch()) {
        $lapak = $data;
        $edit = true;
    }
}
// Isi ulang form jika validasi gagal
$old = $_SESSION['old_lapak'] ?? null;
unset($_SESSION['old_lapak']);
if (is_array($old)) {
    $lapak = array_merge($lapak, $old);
}

$daftar_kategori = ['Makanan', 'Minuman', 'Camilan'];
?>
<section class="page-heading">
    <div>
        <h1><?= $edit ? 'Edit Lapak' : 'Tambah Lapak' ?></h1>
        <p><?= $edit ? 'Perbarui data lapak dan akun penjual.' : 'Daftarkan mitra lapak baru beserta akun penjualnya.' ?></p>
    </div>
    <?php if ($edit): ?>
        <a class="btn-secondary" href="<?= e(url('api/admin/lapak.php')) ?>"><i class="ic ic-arrow-left" aria-hidden="true"></i> Kembali</a>
    <?php endif; ?>
</section>

<section class="panel">
    <form id="formLapak" method="post" action="<?= e(url('api/admin/lapak_proses.php')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan">
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $lapak['id'] ?>"><?php endif; ?>

        <h2>Data Lapak</h2>
        <div class="form-grid">
            <div class="form-group">
                <label for="nama_lapak">Nama Lapak</label>
                <input type="text" id="nama_lapak" name="nama_lapak" value="<?= e($lapak['nama_lapak']) ?>" required maxlength="150">
            </div>

            <div class="form-group">
                <label for="kategori">Kategori Lapak</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach ($daftar_kategori as $kat): ?>
                        <option value="<?= e($kat) ?>" <?= strcasecmp($lapak['kategori'] ?? '', $kat) === 0 ? 'selected' : '' ?>>
                            <?= e($kat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="no_telepon">No Telepon</label>
                <input type="tel" id="no_telepon" name="no_telepon"
                       value="<?= e($lapak['no_telepon']) ?>"
                       required minlength="8" maxlength="15"
                       pattern="[0-9]{8,15}"
                       inputmode="numeric"
                       title="Masukkan hanya angka (8–15 digit, tanpa spasi atau tanda + / -)."
                       autocomplete="tel">
                <span class="hint" id="hint-telepon">Hanya angka (8–15 digit, contoh: 081234567890).</span>
            </div>
        </div>

        <h2 class="section-title">Akun Penjual</h2>
        <p class="hint" style="margin-bottom:16px">Dipakai pemilik lapak untuk masuk sebagai Penjual / Kasir.</p>
        <div class="form-grid">
            <div class="form-group">
                <label for="username">Username Penjual</label>
                <input type="text" id="username" name="username" value="<?= e($lapak['username'] ?? '') ?>"
                       <?= $edit ? 'readonly' : 'required' ?>
                       minlength="4" maxlength="20"
                       pattern="[a-zA-Z][a-zA-Z0-9_.]{3,19}"
                       title="4–20 karakter, diawali huruf, hanya boleh berisi huruf, angka, titik (.), atau garis bawah (_)."
                       autocomplete="off">
                <span class="hint" id="hint-username">4–20 karakter, diawali huruf (huruf, angka, _ atau .).</span>
            </div>

            <div class="form-group">
                <label for="email">Email Penjual</label>
                <input type="email" id="email" name="email" value="<?= e($lapak['email'] ?? '') ?>"
                       <?= $edit ? 'readonly' : 'required' ?>
                       maxlength="255"
                       pattern="^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$"
                       title="Masukkan alamat email yang valid (contoh: nama@domain.com)."
                       autocomplete="off">
                <span class="hint" id="hint-email">Gunakan email aktif dengan domain yang valid (mis. nama@gmail.com).</span>
            </div>

            <div class="form-group full">
                <label for="password"><?= $edit ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password Penjual' ?></label>
                <input type="password" id="password" name="password"
                       <?= $edit ? '' : 'required' ?>
                       minlength="8" maxlength="64"
                       pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])^\S{8,64}$"
                       title="Minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, simbol, dan tanpa spasi."
                       autocomplete="new-password">
                <span class="hint" id="hint-password">Minimal 8 karakter, wajib kombinasi huruf besar, huruf kecil, angka, dan simbol (tanpa spasi).</span>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Simpan Lapak' ?></button>
            <?php if ($edit): ?><a class="btn-secondary" href="<?= e(url('api/admin/lapak.php')) ?>">Batal</a><?php endif; ?>
        </div>
    </form>

    <?php if ($edit): ?>
        <form method="post" action="<?= e(url('api/admin/lapak_proses.php')) ?>"
              data-konfirmasi="Hapus lapak ini beserta akun penjual, menu, dan SELURUH riwayat pesanannya? Tindakan ini tidak bisa dibatalkan.">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id" value="<?= (int) $lapak['id'] ?>">
            <h2 class="section-title">Zona Berbahaya</h2>
            <p class="hint" style="margin-bottom:14px">Menghapus lapak juga menghapus akun penjual, menu, dan seluruh riwayat pesanannya.</p>
            <button type="submit" class="btn-danger">Hapus Lapak</button>
        </form>
    <?php endif; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const isEdit = <?= $edit ? 'true' : 'false' ?>;
    const teleponEl = document.getElementById('no_telepon');
    const usernameEl = document.getElementById('username');
    const emailEl = document.getElementById('email');
    const passwordEl = document.getElementById('password');

    // Daftar username terlarang agar tidak diisi sembarangan
    const reservedUsernames = ['admin', 'administrator', 'root', 'superuser', 'kasir', 'system', 'guest', 'test'];

    function validateTelepon() {
        if (!teleponEl) return true;
        // Hapus otomatis semua karakter selain angka (0-9) saat diketik atau di-paste
        const cleaned = teleponEl.value.replace(/\D+/g, '');
        if (teleponEl.value !== cleaned) {
            teleponEl.value = cleaned;
        }

        let msg = '';
        if (!/^[0-9]{8,15}$/.test(cleaned)) {
            msg = 'Nomor telepon hanya boleh berisi angka (8–15 digit).';
        }

        teleponEl.setCustomValidity(msg);
        return msg === '';
    }

    function validateUsername() {
        if (isEdit) return true;
        const val = usernameEl.value.trim();
        let msg = '';

        if (!/^[a-zA-Z][a-zA-Z0-9_.]{3,19}$/.test(val)) {
            msg = 'Username harus 4–20 karakter, diawali huruf, dan hanya berisi huruf, angka, titik, atau garis bawah.';
        } else if (/\.\.|__|\._|_\./.test(val) || /[._]$/.test(val)) {
            msg = 'Titik atau garis bawah tidak boleh berurutan atau berada di akhir username.';
        } else if (reservedUsernames.includes(val.toLowerCase())) {
            msg = 'Username tersebut tidak diperbolehkan.';
        }

        usernameEl.setCustomValidity(msg);
        return msg === '';
    }

    function validateEmail() {
        if (isEdit) return true;
        const val = emailEl.value.trim();
        let msg = '';

        if (!/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(val)) {
            msg = 'Format email tidak valid. Pastikan memakai domain lengkap (contoh: penjual@gmail.com).';
        }

        emailEl.setCustomValidity(msg);
        return msg === '';
    }

    function validatePassword() {
        const val = passwordEl.value;
        // Pada mode edit, password boleh kosong jika tidak diubah
        if (isEdit && val === '') {
            passwordEl.setCustomValidity('');
            return true;
        }

        let msg = '';
        if (val.length < 8) {
            msg = 'Password minimal 8 karakter.';
        } else if (/\s/.test(val)) {
            msg = 'Password tidak boleh mengandung spasi.';
        } else if (!/[a-z]/.test(val) || !/[A-Z]/.test(val) || !/\d/.test(val) || !/[^A-Za-z0-9]/.test(val)) {
            msg = 'Password wajib mengandung huruf besar, huruf kecil, angka, dan simbol.';
        }

        passwordEl.setCustomValidity(msg);
        return msg === '';
    }

    if (teleponEl) teleponEl.addEventListener('input', validateTelepon);
    if (usernameEl) usernameEl.addEventListener('input', validateUsername);
    if (emailEl) emailEl.addEventListener('input', validateEmail);
    if (passwordEl) passwordEl.addEventListener('input', validatePassword);

    document.getElementById('formLapak').addEventListener('submit', (e) => {
        const valid = validateTelepon() & validateUsername() & validateEmail() & validatePassword();
        if (!valid) {
            e.preventDefault();
            e.target.reportValidity();
        }
    });
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>