<?php
/**
 * Variabel yang bisa diisi halaman sebelum include:
 *   $page_title     judul tab browser
 *   $mode           'app' (default, halaman dengan navigasi) | 'welcome' (beranda) | 'auth' (login/daftar)
 *   $tabs           [['label'=>..,'href'=>..,'key'=>..,'count'=>..], ...] -> navigasi dashboard
 *                   (kosong untuk pembeli/guest -> dibuat otomatis: Daftar Lapak, Menu, Keranjang)
 *   $tab_aktif      key tab yang aktif
 *   $lapak_header   array lapak yang sedang dilihat (dipakai untuk tab "Menu" milik pembeli)
 */

require_once __DIR__ . '/functions.php';

$mode  = $mode ?? 'app';
$flash = flash_ambil();
$login = sudah_login();
$role  = peran(); // guest | pembeli | penjual | admin

// "Brawijaya Street Food" -> "BRAWIJAYA" + "StreetFood"
$namaDepan    = mb_strtoupper((string) strtok(APP_NAME, ' '));
$namaBelakang = str_replace(' ', '', trim(substr(APP_NAME, strlen($namaDepan))));

// Tab otomatis untuk pembeli / guest
if ($mode === 'app' && empty($tabs) && in_array($role, ['guest', 'pembeli'], true)) {
    $tabs = [['key' => 'lapak', 'label' => 'Daftar Lapak', 'href' => 'api/pembeli/lapak.php']];
    if (!empty($lapak_header['id'])) {
        $tabs[] = ['key' => 'menu', 'label' => 'Menu', 'href' => 'api/pembeli/menu.php?lapak=' . (int) $lapak_header['id']];
    }
    $tabs[] = ['key' => 'keranjang', 'label' => 'Keranjang', 'href' => 'api/pembeli/checkout.php', 'count' => cart_jumlah('cart')];
    if ($login) { // Riwayat hanya untuk pembeli yang login (tamu tidak punya riwayat)
        $tabs[] = ['key' => 'riwayat', 'label' => 'Riwayat', 'href' => 'api/pembeli/riwayat.php'];
    }
}

$berandaUrl = url($login ? beranda_peran((string) $_SESSION['role']) : 'api/pembeli/lapak.php');
$navBeranda = url('api/index.php');
$brandHref  = ($mode === 'app') ? $berandaUrl : $navBeranda;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#17130f">
  <title><?= isset($page_title) ? e($page_title) . ' | ' : '' ?><?= e(APP_NAME) ?></title>
  <!-- Favicon & Ikon Aplikasi Bulat HD Logo Brawijaya Street Food -->
  <link id="bsf-favicon" rel="icon" type="image/png" sizes="64x64" href="<?= e(url('images/logo_bsf.jpeg')) ?>">
  <link id="bsf-shortcut-icon" rel="shortcut icon" type="image/png" href="<?= e(url('images/logo_bsf.jpeg')) ?>">
  <link id="bsf-apple-icon" rel="apple-touch-icon" sizes="180x180" href="<?= e(url('images/logo_bsf.jpeg')) ?>">
  <script>
    (function () {
      function renderRoundIcon(img, size, zoom) {
        var c = document.createElement('canvas');
        c.width = c.height = size;
        var ctx = c.getContext('2d');
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.beginPath();
        ctx.arc(size / 2, size / 2, size / 2 - 0.5, 0, Math.PI * 2);
        ctx.clip();
        var side = Math.min(img.naturalWidth || img.width, img.naturalHeight || img.height) / zoom;
        var sx = ((img.naturalWidth || img.width) - side) / 2;
        var sy = ((img.naturalHeight || img.height) - side) / 2;
        ctx.drawImage(img, sx, sy, side, side, 0, 0, size, size);
        return c.toDataURL('image/png');
      }
      var img = new Image();
      img.onload = function () {
        try {
          var tabUrl = renderRoundIcon(img, 64, 1.35);
          document.getElementById('bsf-favicon').href = tabUrl;
          document.getElementById('bsf-shortcut-icon').href = tabUrl;
          document.getElementById('bsf-apple-icon').href = renderRoundIcon(img, 180, 1.35);
        } catch (e) {}
      };
      img.src = <?= json_encode(url('images/logo_bsf.jpeg'), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body<?= $mode === 'auth' ? ' class="auth-body"' : '' ?>>

  <!-- NAVBAR SERAGAM UNTUK SEMUA HALAMAN (welcome, auth, app) -->
  <header class="navbar">
    <div class="navbar-inner">
      <!-- Brand Logo Bulat + Teks (Selalu tampil di desktop & mobile) -->
      <a href="<?= e($brandHref) ?>" class="brand" aria-label="<?= e(APP_NAME) ?>">
        <img src="<?= e(url('images/logo_bsf.jpeg')) ?>" alt="Logo <?= e(APP_NAME) ?>" class="brand-logo">
        <span class="brand-wordmark">
          <span class="brand-main"><?= e($namaDepan) ?></span>
          <span class="brand-sub"><?= e($namaBelakang) ?></span>
        </span>
      </a>

      <?php if ($mode === 'welcome'): ?>
        <!-- Menu Navigasi Tengah khusus Beranda (Desktop Tab Line) -->
        <nav class="nav-tabs" aria-label="Navigasi utama">
          <a href="<?= e($navBeranda) ?>" class="nav-tab active" data-nav-tab>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Beranda</span>
          </a>
          <a href="<?= e(url('api/pembeli/lapak.php')) ?>" class="nav-tab nav-tab-highlight" data-nav-tab>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span>Lihat Lapak</span>
          </a>
          <a href="#cara-pesan" class="nav-tab" data-nav-tab>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span>Cara Pesan</span>
          </a>
          <a href="#lokasi" class="nav-tab" data-nav-tab>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Lokasi</span>
          </a>
        </nav>

        <!-- Aksi Kanan Beranda: Tombol Pill Masuk (Selalu di luar Hamburger) + Tombol Hamburger Mobile -->
        <div class="nav-actions">
          <a href="<?= e(url('auth/login.php')) ?>" class="btn-pill-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            <span>Masuk</span>
          </a>
          <button type="button" class="nav-hamburger" data-nav-toggle aria-label="Buka menu navigasi" aria-expanded="false">
            <svg class="ic-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg class="ic-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true" hidden>
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>

      <?php elseif ($mode === 'auth'): ?>
        <!-- Aksi Kanan Halaman Login / Register -->
        <div class="nav-actions">
          <a href="<?= e($navBeranda) ?>" class="bn-back">
            <i class="ic ic-arrow-left" aria-hidden="true"></i> Kembali
          </a>
        </div>

      <?php else: ?>
        <!-- Aksi Kanan Halaman Pembeli, Penjual, & Admin -->
        <div class="nav-actions">
          <!-- Menampilkan nama pengguna yang sedang login -->
          <span class="user-chip"><?= e($login ? ($_SESSION['username'] ?? 'User') : 'Tamu') ?></span>
          <?php if ($login): ?>
            <form method="post" action="<?= e(url('auth/logout.php')) ?>" class="form-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn-secondary btn-nav-compact">Keluar</button>
            </form>
          <?php else: ?>
            <a href="<?= e(url('auth/login.php')) ?>" class="btn-pill-gold">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
              </svg>
              <span>Masuk</span>
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($mode === 'welcome'): ?>
      <!-- Dropdown Menu Mobile khusus Beranda (Tombol Masuk tetap berada di luar) -->
      <div class="nav-mobile-drawer" data-nav-drawer hidden>
        <a href="<?= e($navBeranda) ?>" class="nav-mobile-link active" data-nav-mobile-link>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          <span>Beranda</span>
        </a>
        <a href="<?= e(url('api/pembeli/lapak.php')) ?>" class="nav-mobile-link" data-nav-mobile-link>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
          </svg>
          <span>Lihat Lapak</span>
        </a>
        <a href="#cara-pesan" class="nav-mobile-link" data-nav-mobile-link>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
          <span>Cara Pesan</span>
        </a>
        <a href="#lokasi" class="nav-mobile-link" data-nav-mobile-link>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          <span>Lokasi</span>
        </a>
      </div>
    <?php endif; ?>
  </header>

  <?php if ($mode === 'welcome'): ?>
    <main>
      <?php if ($flash): ?>
        <div class="page-container" style="padding-bottom:0">
          <p class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['pesan']) ?></p>
        </div>
      <?php endif; ?>

  <?php elseif ($mode === 'auth'): ?>
    <main class="auth-container">

  <?php else: ?>
    <?php if (!empty($tabs)): ?>
      <!-- deretan tab penjual -->
      <nav class="dashboard-nav" aria-label="Navigasi">
        <!-- membuat tab otomatis dari daftar -->
        <?php foreach ($tabs as $t): ?>
          <a href="<?= e(url($t['href'])) ?>"<?= ($tab_aktif ?? '') === $t['key'] ? ' class="active" aria-current="page"' : '' ?>>
            <?= e($t['label']) ?>
            <?php if (isset($t['count'])): ?><span class="count" data-cart-count><?= (int) $t['count'] ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
    <main class="page-container">
      <?php if ($flash): ?>
        <p class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['pesan']) ?></p>
      <?php endif; ?>
  <?php endif; ?>