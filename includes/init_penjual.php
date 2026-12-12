<?php
/**
- Dipanggil di awal setiap halaman penjual (setelah $page_title & $tab_aktif diisi).
- Memeriksa peran, memuat lapak milik penjual, lalu mencetak header + tab.
- Menyediakan: $lapak (array lapak milik penjual).
 */
require_once __DIR__ . '/functions.php';
wajib_peran('penjual');
bersihkan_kedaluwarsa($pdo);

$lapak = lapak_saya($pdo);

// Hitung pesanan aktif untuk badge tab Pesanan & baseline notifikasi 10 detik
$pesananDiproses = 0;
$pesananMaxId    = 0;
$pesananMenunggu = 0;
if ($lapak) {
    $stNotif = $pdo->prepare(
        "SELECT
            COUNT(*) FILTER (WHERE status_pesanan = 'diproses') AS diproses,
            COALESCE(MAX(id_pesanan) FILTER (WHERE status_pesanan = 'diproses'), 0) AS max_id,
            COUNT(*) FILTER (WHERE status_pesanan = 'menunggu') AS menunggu
         FROM pesanan
         WHERE id_pedagang = ? AND status_pesanan IN ('diproses', 'menunggu')"
    );
    $stNotif->execute([$lapak['id']]);
    $rowNotif = $stNotif->fetch();
    if ($rowNotif) {
        $pesananDiproses = (int) $rowNotif['diproses'];
        $pesananMaxId    = (int) $rowNotif['max_id'];
        $pesananMenunggu = (int) $rowNotif['menunggu'];
    }
}

$tabs = [
    ['key' => 'stok',       'label' => 'Stok Menu',    'href' => 'api/penjual/stok.php'],
    ['key' => 'kasir',      'label' => 'Kasir',        'href' => 'api/penjual/kasir.php'],
    ['key' => 'pesanan',    'label' => 'Pesanan',      'href' => 'api/penjual/pesanan.php', 'count' => $pesananDiproses],
    ['key' => 'riwayat',    'label' => 'Riwayat',      'href' => 'api/penjual/riwayat.php'],
    ['key' => 'pendapatan', 'label' => 'Pendapatan',   'href' => 'api/penjual/pendapatan.php'],
    ['key' => 'profil',     'label' => 'Profil Lapak', 'href' => 'api/penjual/profil.php'],
];
$judul_header = $lapak['nama_lapak'] ?? 'Lapak belum terdaftar';
$lapak_header = $lapak ?: ['nama_lapak' => '?'];

// Konfigurasi notifikasi realtime ringan (dipakai oleh includes/footer.php)
$penjual_notif_cfg = $lapak ? [
    'cekUrl'     => url('api/penjual/pesanan_cek.php'),
    'pesananUrl' => url('api/penjual/pesanan.php'),
    'isPesanan'  => ($tab_aktif ?? '') === 'pesanan',
    'diproses'   => $pesananDiproses,
    'maxId'      => $pesananMaxId,
    'menunggu'   => $pesananMenunggu,
] : null;

// Pengingat jika toko ditutup (pembeli tidak bisa melihat lapak ini)
$tokoTutup = $lapak && $lapak['status_toko'] !== 'buka';

include __DIR__ . '/header.php';

if (!$lapak) {
    echo '<p class="flash flash-error" role="status">Akun Anda belum terhubung ke lapak mana pun. Hubungi admin.</p>';
    include __DIR__ . '/footer.php';
    exit;
}
if ($tokoTutup) {
    echo '<p class="flash flash-info" role="status">Toko sedang ditutup, sehingga tidak tampil bagi pembeli. Buka kembali di tab Stok Menu.</p>';
}
?>
<div id="banner-pesanan-baru" class="flash flash-success" role="alert" style="display:none; align-items:center; justify-content:space-between; gap:12px;">
    <span id="banner-pesanan-teks">Ada pesanan baru masuk!</span>
    <a href="<?= e(url('api/penjual/pesanan.php')) ?>" class="btn-primary" style="padding:6px 12px; font-size:0.875rem; white-space:nowrap;">Lihat Pesanan</a>
</div>