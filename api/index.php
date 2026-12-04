<?php
require_once __DIR__ . '/../includes/functions.php';

// Sudah login -> langsung ke beranda sesuai peran
if (sudah_login()) {
    redirect(beranda_peran((string) $_SESSION['role']));
}

$page_title = 'Selamat Datang';
$mode = 'welcome';
include __DIR__ . '/../includes/header.php';
?>
<section class="hero hero-food">
    <div class="hero-content">
        <p class="hero-badge"><span class="hero-dot" aria-hidden="true"></span>Jl. Besar Ijen No.25A, Klojen, Malang &bull; Buka 18.00 &ndash; 22.00 WIB</p>

        <h1>
            Pesan Makanan Brawijaya Street Food dari HP:
            <span>Cepat, Praktis, Tanpa Antre.</span>
        </h1>

        <p class="hero-description">Banyak lapak street food dalam satu tempat. Pilih menunya, pesan dari HP, lalu ambil langsung di lapak saat pesananmu siap.</p>

        <div class="hero-cta">
            <p class="hero-cta-text">Ingin memesan? Klik tombol di bawah, Lihat lapak favoritmu, lalu pilih menunya</p>
            <a href="<?= e(url('api/pembeli/lapak.php')) ?>" class="hero-cta-btn">Lihat Lapak &rarr;</a>
        </div>
    </div>
</section>

<section id="cara-pesan" class="cara-pesan">
    <div class="cara-head">
        <div>
            <p class="cara-eyebrow">Alur Pemesanan</p>
            <h2>Cara pesan</h2>
        </div>
        <p class="cara-sub">Praktis langsung dari meja tanpa perlu berdiri mengantre.</p>
    </div>

    <div class="cara-card">
        <div class="cara-step">
            <span class="cara-num" aria-hidden="true">01</span>
            <h3>Pilih lapak &amp; menu</h3>
            <p>Telusuri daftar lapak yang buka hari ini, lihat stok &amp; harga menu, lalu masukkan ke keranjang.</p>
        </div>
        <div class="cara-step">
            <span class="cara-num" aria-hidden="true">02</span>
            <h3>Pesan tanpa antre</h3>
            <p>Selesaikan pembayaran via QRIS atau tunai di kasir lapak. Pesanan langsung masuk ke antrean dapur.</p>
        </div>
        <div class="cara-step">
            <span class="cara-num" aria-hidden="true">03</span>
            <h3>Ambil langsung di lapak</h3>
            <p>Pantau status pesananmu dari HP. Tunjukkan nomor pesanan dan ambil langsung di lapak saat sudah siap.</p>
        </div>
    </div>
</section>

<section id="lokasi" class="lokasi">
    <div class="lokasi-grid">
        <div class="lokasi-map">
            <iframe
                title="Peta lokasi Brawijaya Street Food"
                src="https://www.google.com/maps?q=Jl.+Besar+Ijen+No.25A,+Klojen,+Kota+Malang&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen></iframe>
            <div class="lokasi-map-foot">
                <p><span class="lokasi-dot" aria-hidden="true"></span>Titik Kumpul: Koridor Jl. Besar Ijen No.25A, Klojen</p>
                <a href="https://maps.google.com/?q=Jl.+Besar+Ijen+No.25A,+Klojen,+Kota+Malang" target="_blank" rel="noopener">Buka di Google Maps &nearr;</a>
            </div>
        </div>

        <div class="lokasi-info">
            <p class="lokasi-eyebrow">Lokasi Sentra Kuliner</p>
            <h2>Mudah dijangkau di jantung Kota Malang</h2>
            <p class="lokasi-desc">Berlokasi strategis di kawasan ikonik <strong>Jl. Besar Ijen No.25A, Klojen, Kota Malang</strong>. Area duduk terbuka yang nyaman dengan akses parkir motor &amp; mobil tepat di depan deretan tenda kuliner.</p>

            <div class="lokasi-row">
                <span class="lokasi-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                <div>
                    <strong>Alamat Lengkap</strong>
                    <p>Jl. Besar Ijen No.25A, Gading Kasri, Kec. Klojen, Kota Malang, Jawa Timur 65115</p>
                </div>
            </div>

            <div class="lokasi-row">
                <span class="lokasi-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                </span>
                <div>
                    <strong>Jam Operasional</strong>
                    <p>Setiap hari &bull; 18.00 &ndash; 22.00 WIB</p>
                </div>
            </div>

            <a href="https://maps.google.com/?q=Jl.+Besar+Ijen+No.25A,+Klojen,+Kota+Malang" target="_blank" rel="noopener" class="lokasi-btn">Petunjuk Arah &nearr;</a>
        </div>
    </div>
</section>

<section class="banner-wrap">
    <div class="banner-cta">
        <div class="banner-copy">
            <p class="banner-eyebrow">Mampir Sekarang</p>
            <h3>Lapar atau sekadar ingin nongkrong malam di Jl. Ijen?</h3>
            <p>Yuk mampir dan cicipi beragam pilihan kuliner hangat, camilan, hingga minuman segar di Brawijaya Street Food Corner.</p>
        </div>
        <a href="<?= e(url('api/pembeli/lapak.php')) ?>" class="banner-btn">Jelajahi Menu Lapak &rarr;</a>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>