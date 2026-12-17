<?php
/* Memuat fungsi bantu (cek login, redirect, token form, dan lain-lain) */
require_once __DIR__ . '/../includes/functions.php';

/* Yang sudah login tidak perlu daftar: langsung diarahkan ke beranda sesuai perannya */
if (sudah_login()) {
    redirect(beranda_peran((string) $_SESSION['role']));
}

/* Mengambil username dan email yang tadi diketik kalau pendaftaran gagal, lalu dihapus dari session */
$old = $_SESSION['old_register'] ?? [];
unset($_SESSION['old_register']);

/* Judul tab "Buat Akun", mode halaman auth (latar foto, kotak di tengah), lalu pasang header */
$page_title = 'Buat Akun';
$mode = 'auth';
include __DIR__ . '/../includes/header.php';
?>
<?php /* KOTAK REGISTER di tengah layar: judul "Buat Akun Baru" dan keterangannya */ ?>
<section class="auth-card">
    <div class="auth-icon" aria-hidden="true"></div>

    <h1>Buat Akun Baru</h1>
    <p class="auth-description">Daftar untuk menikmati layanan <?= e(APP_NAME) ?>.</p>

    <?php /* Kotak pesan: muncul kalau server menolak, misalnya username sudah dipakai */ ?>
    <?php if ($flash): ?>
        <p class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['pesan']) ?></p>
    <?php endif; ?>

    <?php /* FORM DAFTAR: dikirim ke proses_register.php, disertai token rahasia (csrf) agar tidak bisa dipalsukan */ ?>
    <form id="formRegister" method="post" action="<?= e(url('auth/proses_register.php')) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <?php /* Kolom USERNAME: 4-20 karakter, diawali huruf. value mengisi ulang ketikan lama; teks kecil di bawahnya petunjuk */ ?>
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?= e($old['username'] ?? '') ?>"
                   placeholder="Buat username" required
                   minlength="4" maxlength="20"
                   pattern="[a-zA-Z][a-zA-Z0-9_.]{3,19}"
                   title="4–20 karakter, diawali huruf, hanya boleh berisi huruf, angka, titik (.), atau garis bawah (_)."
                   autocomplete="username">
            <span class="hint">4–20 karakter, diawali huruf (huruf, angka, _ atau .).</span>
        </div>

        <div class="form-group">
            <?php /* Kolom EMAIL: harus format lengkap seperti nama@gmail.com */ ?>
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?= e($old['email'] ?? '') ?>"
                   placeholder="nama@email.com" required maxlength="255"
                   pattern="^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$"
                   title="Masukkan alamat email yang valid (contoh: nama@domain.com)."
                   autocomplete="email">
            <span class="hint">Gunakan email aktif dengan domain yang valid (mis. nama@gmail.com).</span>
        </div>

        <div class="form-group">
            <?php /* Kolom PASSWORD: minimal 8 karakter, wajib huruf besar, kecil, angka, simbol, tanpa spasi */ ?>
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Minimal 8 karakter" required
                   minlength="8" maxlength="64"
                   pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])^\S{8,64}$"
                   title="Minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, simbol, dan tanpa spasi."
                   autocomplete="new-password">
            <span class="hint">Minimal 8 karakter, wajib kombinasi huruf besar, huruf kecil, angka, dan simbol (tanpa spasi).</span>
        </div>

        <div class="form-group">
            <?php /* Kolom KONFIRMASI: password diketik ulang dan harus sama */ ?>
            <label for="konfirmasi">Konfirmasi Password</label>
            <input type="password" id="konfirmasi" name="konfirmasi"
                   placeholder="Ulangi password" required
                   minlength="8" maxlength="64"
                   autocomplete="new-password" data-sama-dengan="#password">
        </div>

        <?php /* Tombol emas "Daftar Sekarang" */ ?>
        <button type="submit" class="auth-submit">Daftar Sekarang</button>
    </form>

    <?php /* Di bawah form: garis "atau", tombol lihat menu sebagai tamu, dan link ke halaman login */ ?>
    <div class="auth-divider"><span>atau</span></div>

    <a href="<?= e(url('api/pembeli/lapak.php')) ?>" class="auth-guest">Lihat Menu sebagai Tamu</a>

    <p class="auth-register">
        Sudah memiliki akun?
        <a href="<?= e(url('auth/login.php')) ?>">Masuk di sini</a>
    </p>
</section>

<?php /* PENGECEKAN DI BROWSER: menampilkan pesan salah sebelum form dikirim ke server */ ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Mengambil keempat kolom isian, dan daftar username yang dilarang
    const usernameEl = document.getElementById('username');
    const emailEl = document.getElementById('email');
    const passwordEl = document.getElementById('password');
    const konfirmasiEl = document.getElementById('konfirmasi');

    const reservedUsernames = ['admin', 'administrator', 'root', 'superuser', 'kasir', 'system', 'guest', 'test'];

    // Cek username: format, titik/garis bawah berurutan atau di akhir, dan nama terlarang
    function validateUsername() {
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

    // Cek format email
    function validateEmail() {
        const val = emailEl.value.trim();
        let msg = '';

        if (!/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(val)) {
            msg = 'Format email tidak valid. Pastikan memakai domain lengkap (contoh: nama@gmail.com).';
        }

        emailEl.setCustomValidity(msg);
        return msg === '';
    }

    // Cek panjang, spasi, dan kombinasi karakter password; konfirmasinya ikut dicek ulang
    function validatePassword() {
        const val = passwordEl.value;
        let msg = '';

        if (val.length < 8) {
            msg = 'Password minimal 8 karakter.';
        } else if (/\s/.test(val)) {
            msg = 'Password tidak boleh mengandung spasi.';
        } else if (!/[a-z]/.test(val) || !/[A-Z]/.test(val) || !/\d/.test(val) || !/[^A-Za-z0-9]/.test(val)) {
            msg = 'Password wajib mengandung huruf besar, huruf kecil, angka, dan simbol.';
        }

        passwordEl.setCustomValidity(msg);
        validateKonfirmasi();
        return msg === '';
    }

    // Cek konfirmasi sama dengan password
    function validateKonfirmasi() {
        const msg = (konfirmasiEl.value !== passwordEl.value)
            ? 'Konfirmasi password tidak cocok dengan password.'
            : '';
        konfirmasiEl.setCustomValidity(msg);
        return msg === '';
    }

    // Setiap kali mengetik, kolom terkait langsung dicek
    usernameEl.addEventListener('input', validateUsername);
    emailEl.addEventListener('input', validateEmail);
    passwordEl.addEventListener('input', validatePassword);
    konfirmasiEl.addEventListener('input', validateKonfirmasi);

    // Saat tombol Daftar diklik: semua dicek; kalau ada yang salah, pengiriman dibatalkan dan pesannya ditampilkan
    document.getElementById('formRegister').addEventListener('submit', (e) => {
        const valid = validateUsername() & validateEmail() & validatePassword() & validateKonfirmasi();
        if (!valid) {
            e.preventDefault();
            e.target.reportValidity();
        }
    });
});
</script>
<?php /* Memasang footer (bagian bawah halaman) */ ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>