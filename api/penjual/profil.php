<?php
require_once __DIR__ . '/../../includes/functions.php';
$page_title = 'Profil Lapak';
$tab_aktif = 'profil';
require __DIR__ . '/../../includes/init_penjual.php';
$adaLogo = bool_db($lapak['punya_logo'] ?? false);
$adaQris = bool_db($lapak['punya_qris'] ?? false);
?>
<style>
.qris-preview {
    width: 220px;
    aspect-ratio: auto;
    padding: 10px;
    background: #fff;
    border-radius: 14px;
    object-fit: contain;
}
</style>

<section class="page-heading">
    <div>
        <h1>Profil Lapak</h1>
        <p>Atur logo dan kode QRIS statis lapak yang tampil untuk pembeli.</p>
    </div>
</section>

<section class="panel">
    <div class="profil-logo">
        <div class="stall-avatar profil-avatar" aria-hidden="true"><?= avatar_lapak($lapak) ?></div>
        <div>
            <h2 style="margin-bottom:4px"><?= e($lapak['nama_lapak']) ?></h2>
            <p class="hint"><?= e($lapak['kategori']) ?></p>
        </div>
    </div>

    <form method="post" action="<?= e(url('api/penjual/profil_proses.php')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan">
        <div class="form-group">
            <label for="logo">Logo Lapak</label>
            <!-- pilih gambar JPG/PNG/WebP -->
            <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" required data-preview="#logo-baru">
            <img id="logo-baru" class="foto-preview" alt="Pratinjau logo baru" hidden>
            <span class="hint">JPG, PNG, atau WebP, maks. 2 MB. Gunakan gambar persegi; akan tampil bulat.</span>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-primary"><?= $adaLogo ? 'Ganti Logo' : 'Unggah Logo' ?></button>
        </div>
    </form>

    <?php if ($adaLogo): ?>
        <form method="post" action="<?= e(url('api/penjual/profil_proses.php')) ?>" data-konfirmasi="Hapus logo lapak?" style="margin-top:12px">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="hapus">
            <button type="submit" class="btn-danger">Hapus Logo</button>
        </form>
    <?php endif; ?>

    <h2 class="section-title">QRIS Statis Lapak</h2>
    <p class="hint" style="margin-bottom:14px">
        Unggah gambar QRIS asli milik lapak Anda. Kode QR ini akan ditampilkan kepada pembeli saat membayar pesanan.
    </p>

    <?php if ($adaQris): ?>
        <div style="margin-bottom:16px">
            <span class="badge badge-success" style="margin-bottom:10px">QRIS Terpasang</span>
            <img src="<?= e(gambar_url('qris', (int) $lapak['id'])) ?>" alt="QRIS <?= e($lapak['nama_lapak']) ?>" class="foto-preview qris-preview">
        </div>
    <?php else: ?>
        <div style="margin-bottom:14px">
            <span class="badge badge-warning">Belum Ada QRIS</span>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('api/penjual/profil_proses.php')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan_qris">
        <div class="form-group">
            <label for="qris">Gambar QRIS Lapak</label>
            <input type="file" id="qris" name="qris" accept="image/jpeg,image/png,image/webp" required data-preview="#qris-baru">
            <img id="qris-baru" class="foto-preview qris-preview" alt="Pratinjau QRIS baru" hidden>
            <span class="hint">JPG, PNG, atau WebP, maks. 2 MB. Pastikan kode QR terlihat jelas dan tidak terpotong.</span>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-primary"><?= $adaQris ? 'Ganti QRIS' : 'Unggah QRIS' ?></button>
        </div>
    </form>

    <?php if ($adaQris): ?>
        <form method="post" action="<?= e(url('api/penjual/profil_proses.php')) ?>" data-konfirmasi="Hapus QRIS lapak ini?" style="margin-top:12px">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="hapus_qris">
            <button type="submit" class="btn-danger">Hapus QRIS</button>
        </form>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../../includes/footer.php'; ?>