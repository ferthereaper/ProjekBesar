<?php
$mode = $mode ?? 'app';

// Tampilkan keranjang melayang hanya untuk pembeli/tamu saat berada di halaman Menu atau Daftar Lapak
$tampilKeranjangMelayang = ($mode === 'app')
    && function_exists('peran')
    && in_array(peran(), ['guest', 'pembeli'], true)
    && in_array($tab_aktif ?? '', ['menu', 'lapak'], true);

// Hitung jumlah awal item di keranjang pembeli saat halaman pertama kali dimuat
$jumlahKeranjangAwal = $tampilKeranjangMelayang && function_exists('cart_jumlah')
    ? (int) cart_jumlah('cart')
    : 0;
?>
  </main>

  <?php if ($mode === 'welcome'): ?>
    <!-- Footer 3 Kolom Lengkap (Hanya tampil di halaman Beranda) -->
    <footer class="bsf-footer">
      <div class="bsf-footer-inner">
        <div class="bsf-footer-grid">
          <!-- Kolom 1: Alamat -->
          <div class="bsf-footer-col bsf-footer-col-address">
            <h3>Alamat</h3>
            <p>
              Jl. Besar Ijen No.25A,<br>
              Klojen, Kota Malang,<br>
              Jawa Timur 65115
            </p>
            <a href="https://maps.google.com/?q=Jl.+Besar+Ijen+No.25A,+Klojen,+Kota+Malang" target="_blank" rel="noopener noreferrer" class="bsf-footer-link">
              <span>Lihat lokasi</span>
              <span aria-hidden="true">↗</span>
            </a>
          </div>

          <!-- Kolom 2: Jam Operasional -->
          <div class="bsf-footer-col">
            <h3>Jam Operasional</h3>
            <p>Buka setiap hari</p>
            <p class="bsf-footer-hours">18.00 – 22.00 WIB</p>
            <div class="bsf-footer-status">
              <span class="bsf-footer-dot" aria-hidden="true"></span>
              <span>Melayani setiap hari</span>
            </div>
          </div>

          <!-- Kolom 3: Hubungi Kami -->
          <div class="bsf-footer-col">
            <h3>Hubungi Kami</h3>
            <div class="bsf-footer-contact">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
              </svg>
              <span>08xx-xxxx-xxxx</span>
            </div>
            <div class="bsf-footer-contact">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
              <span>08xx-xxxx-xxxx</span>
            </div>
            <div class="bsf-footer-contact">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
              <span>halo@brawijayastreetfood.id</span>
            </div>
          </div>
        </div>

        <div class="bsf-footer-bottom">
          <p>© <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.</p>
        </div>
      </div>
    </footer>
  <?php else: ?>
    <!-- Footer Ringkas untuk halaman selain Beranda -->
    <footer class="bsf-footer bsf-footer-compact">
      <div class="bsf-footer-inner">
        <div class="bsf-footer-bottom">
          <p>© <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.</p>
        </div>
      </div>
    </footer>
  <?php endif; ?>

  <script src="<?= e(url('assets/js/app.js')) ?>"></script>

  <?php if ($tampilKeranjangMelayang): ?>
    <!-- Keranjang Melayang Pembeli (Opsi 5: Bulat Amber + Pulse Ring) -->
    <style>
      @keyframes bsfFloatCartPopIn {
        0% {
          opacity: 0;
          transform: scale(0.45) translateY(18px);
        }
        65% {
          opacity: 1;
          transform: scale(1.08) translateY(-3px);
        }
        100% {
          opacity: 1;
          transform: scale(1) translateY(0);
        }
      }

      @keyframes bsfFloatCartBounce {
        0%, 100% {
          transform: scale(1);
        }
        40% {
          transform: scale(1.12) translateY(-3px);
        }
        75% {
          transform: scale(0.96);
        }
      }

      @keyframes bsfFloatPulseRing {
        0% {
          transform: scale(1);
          opacity: 0.75;
        }
        100% {
          transform: scale(1.55);
          opacity: 0;
        }
      }

      /* Posisi keranjang melayang: tidak menempel terlalu ke sudut bawah layar */
      .bsf-float-cart-wrap {
        position: fixed;
        bottom: 80px;
        right: 28px;
        z-index: 900;
        opacity: 0;
        transform: scale(0.45) translateY(18px);
        pointer-events: none;
        transition: opacity 0.28s ease, transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
      }

      @media (min-width: 640px) {
        .bsf-float-cart-wrap {
          bottom: 48px;
          right: 40px;
        }
      }

      .bsf-float-cart-wrap.is-visible {
        opacity: 1;
        transform: scale(1) translateY(0);
        pointer-events: auto;
      }

      .bsf-float-cart-wrap.is-pop-in {
        animation: bsfFloatCartPopIn 0.36s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
      }

      .bsf-float-cart-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .bsf-float-cart-ring {
        position: absolute;
        inset: 0;
        border-radius: 9999px;
        border: 2px solid #f5a623;
        pointer-events: none;
        opacity: 0;
      }

      .bsf-float-cart-ring.is-pulse {
        animation: bsfFloatPulseRing 0.75s cubic-bezier(0.22, 1, 0.36, 1) forwards;
      }

      .bsf-float-cart-btn {
        position: relative;
        width: 64px;
        height: 64px;
        border-radius: 9999px;
        background-color: #f5a623;
        color: #12100e;
        box-shadow: 0 12px 32px rgba(245, 166, 35, 0.42);
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background-color 0.18s ease, transform 0.18s ease;
      }

      .bsf-float-cart-btn:hover {
        background-color: #e09212;
        color: #12100e;
      }

      .bsf-float-cart-btn:active {
        transform: scale(0.95);
      }

      .bsf-float-cart-btn.is-bounce {
        animation: bsfFloatCartBounce 0.32s cubic-bezier(0.34, 1.56, 0.64, 1);
      }

      .bsf-float-cart-btn svg {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
      }

      .bsf-float-cart-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        min-width: 26px;
        height: 26px;
        padding: 0 6px;
        border-radius: 9999px;
        background-color: #12100e;
        color: #ffffff;
        border: 2px solid #f5a623;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.45);
        font-size: 12px;
        font-weight: 800;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
      }
    </style>

    <div
      id="bsfFloatingCartWrap"
      class="bsf-float-cart-wrap<?= $jumlahKeranjangAwal > 0 ? ' is-visible' : '' ?>"
    >
      <div class="bsf-float-cart-inner">
        <span id="bsfFloatingCartRing" class="bsf-float-cart-ring" aria-hidden="true"></span>
        <a
          id="bsfFloatingCartBtn"
          href="<?= e(url('api/pembeli/checkout.php')) ?>"
          title="Lihat Keranjang (<?= $jumlahKeranjangAwal ?> item)"
          aria-label="Lihat Keranjang (<?= $jumlahKeranjangAwal ?> item)"
          class="bsf-float-cart-btn"
        >
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="8" cy="21" r="1.2"/>
            <circle cx="19" cy="21" r="1.2"/>
            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
          </svg>
          <span id="bsfFloatingCartBadge" class="bsf-float-cart-badge"><?= $jumlahKeranjangAwal ?></span>
        </a>
      </div>
    </div>

    <script>
      (function () {
        const wrap = document.getElementById('bsfFloatingCartWrap');
        const btn = document.getElementById('bsfFloatingCartBtn');
        const badge = document.getElementById('bsfFloatingCartBadge');
        const ring = document.getElementById('bsfFloatingCartRing');
        if (!wrap || !btn || !badge || !ring) return;

        let currentCount = <?= $jumlahKeranjangAwal ?>;
        let isShown = currentCount > 0;

        function triggerPulse() {
          ring.classList.remove('is-pulse');
          void ring.offsetWidth;
          ring.classList.add('is-pulse');
        }

        function updateFloatingCart(nextCount) {
          const count = Math.max(0, parseInt(nextCount, 10) || 0);
          badge.textContent = count;
          btn.setAttribute('title', 'Lihat Keranjang (' + count + ' item)');
          btn.setAttribute('aria-label', 'Lihat Keranjang (' + count + ' item)');

          if (count <= 0) {
            wrap.classList.remove('is-visible', 'is-pop-in');
            isShown = false;
            currentCount = 0;
            return;
          }

          if (!isShown) {
            wrap.classList.add('is-visible');
            wrap.classList.remove('is-pop-in');
            void wrap.offsetWidth;
            wrap.classList.add('is-pop-in');
            triggerPulse();
            isShown = true;
          } else if (count > currentCount) {
            btn.classList.remove('is-bounce');
            void btn.offsetWidth;
            btn.classList.add('is-bounce');
            triggerPulse();
          }

          currentCount = count;
        }

        // 1. Pantau perubahan angka pada badge [data-cart-count] yang diperbarui oleh app.js
        const counterTargets = document.querySelectorAll('[data-cart-count]');
        if (counterTargets.length > 0 && 'MutationObserver' in window) {
          const observer = new MutationObserver(function () {
            const raw = (counterTargets[0].textContent || '').replace(/\D+/g, '');
            if (raw !== '') {
              updateFloatingCart(parseInt(raw, 10));
            }
          });
          counterTargets.forEach(function (el) {
            observer.observe(el, { childList: true, characterData: true, subtree: true });
          });
        }

        // 2. Sinkronisasi langsung dari respons JSON endpoint api/keranjang.php
        if (typeof window.fetch === 'function') {
          const nativeFetch = window.fetch;
          window.fetch = function () {
            const reqUrl = typeof arguments[0] === 'string'
              ? arguments[0]
              : (arguments[0] && arguments[0].url ? arguments[0].url : '');

            const pending = nativeFetch.apply(this, arguments);
            if (reqUrl.indexOf('keranjang.php') !== -1) {
              pending.then(function (response) {
                if (response && response.ok) {
                  response.clone().json().then(function (data) {
                    if (data && typeof data.jumlah === 'number') {
                      updateFloatingCart(data.jumlah);
                    }
                  }).catch(function () {});
                }
              }).catch(function () {});
            }
            return pending;
          };
        }
      })();
    </script>
  <?php endif; ?>

  <?php if (!empty($penjual_notif_cfg) && is_array($penjual_notif_cfg)): ?>
    <!-- Notifikasi Realtime & Suara Pesanan Masuk untuk Penjual -->
    <script>
      (function () {
        const cfg = <?= json_encode($penjual_notif_cfg, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
        if (!cfg || !cfg.cekUrl) return;

        const STORAGE_KEY = 'bsf_notif_suara';
        const btnSuara = document.getElementById('btn-suara-notif');
        const banner = document.getElementById('banner-pesanan-baru');
        const bannerTeks = document.getElementById('banner-pesanan-teks');
        const tabPesananBadge = document.querySelector('.dashboard-nav a[href*="pesanan.php"] .count');

        let suaraAktif = false;
        try {
          suaraAktif = localStorage.getItem(STORAGE_KEY) === '1';
        } catch (e) {}

        let audioCtx = null;
        let lastDiproses = parseInt(cfg.diproses, 10) || 0;
        let lastMaxId = parseInt(cfg.maxId, 10) || 0;
        let lastMenunggu = parseInt(cfg.menunggu, 10) || 0;
        let sedangCek = false;
        let akanReload = false;

        function siapkanAudio() {
          const AudioContextClass = window.AudioContext || window.webkitAudioContext;
          if (!AudioContextClass) return null;
          if (!audioCtx) {
            audioCtx = new AudioContextClass();
          }
          if (audioCtx.state === 'suspended') {
            audioCtx.resume().catch(function () {});
          }
          return audioCtx;
        }

        // Bunyi chime 2-nada (A5 -> D6) memakai Web Audio API tanpa perlu file MP3 eksternal
        function bunyikanNotif() {
          if (navigator.vibrate) {
            try { navigator.vibrate([200, 100, 200]); } catch (e) {}
          }
          const ctx = siapkanAudio();
          if (!ctx) return;

          const playChime = function () {
            const now = ctx.currentTime;
            const nada = [
              { freq: 880, start: 0, dur: 0.22 },
              { freq: 1174.66, start: 0.18, dur: 0.38 }
            ];

            nada.forEach(function (n) {
              const osc = ctx.createOscillator();
              const gain = ctx.createGain();
              osc.type = 'sine';
              osc.frequency.setValueAtTime(n.freq, now + n.start);

              gain.gain.setValueAtTime(0.0001, now + n.start);
              gain.gain.exponentialRampToValueAtTime(0.28, now + n.start + 0.02);
              gain.gain.exponentialRampToValueAtTime(0.0001, now + n.start + n.dur);

              osc.connect(gain);
              gain.connect(ctx.destination);
              osc.start(now + n.start);
              osc.stop(now + n.start + n.dur + 0.03);
            });
          };

          if (ctx.state === 'suspended') {
            ctx.resume().then(playChime).catch(function () {});
          } else {
            playChime();
          }
        }

        function perbaruiTampilanTombol() {
          if (!btnSuara) return;
          btnSuara.setAttribute('aria-pressed', suaraAktif ? 'true' : 'false');
          btnSuara.classList.toggle('btn-success', suaraAktif);
          btnSuara.classList.toggle('btn-secondary', !suaraAktif);
          btnSuara.textContent = suaraAktif ? '🔔 Suara Aktif' : '🔕 Aktifkan Suara';
        }

        if (btnSuara) {
          perbaruiTampilanTombol();
          btnSuara.addEventListener('click', function () {
            suaraAktif = !suaraAktif;
            try {
              localStorage.setItem(STORAGE_KEY, suaraAktif ? '1' : '0');
            } catch (e) {}
            perbaruiTampilanTombol();

            if (suaraAktif) {
              siapkanAudio();
              bunyikanNotif();
            }
          });
        }

        // Buka kunci AudioContext otomatis saat interaksi pertama jika suara sudah aktif sebelumnya
        if (suaraAktif) {
          const unlockAudio = function () {
            siapkanAudio();
            document.removeEventListener('pointerdown', unlockAudio);
            document.removeEventListener('keydown', unlockAudio);
          };
          document.addEventListener('pointerdown', unlockAudio, { passive: true });
          document.addEventListener('keydown', unlockAudio, { passive: true });
        }

        function cekPesananBaru() {
          if (sedangCek || akanReload) return;
          sedangCek = true;

          fetch(cfg.cekUrl, {
            method: 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: { 'Accept': 'application/json' }
          })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (data) {
              if (!data || !data.ok) return;

              const diproses = parseInt(data.diproses, 10) || 0;
              const maxId = parseInt(data.max_id, 10) || 0;
              const menunggu = parseInt(data.menunggu, 10) || 0;

              if (tabPesananBadge) {
                tabPesananBadge.textContent = diproses;
              }

              const adaPesananBaru = (maxId > lastMaxId) || (diproses > lastDiproses);
              const jumlahBerubahDiHalamanPesanan = cfg.isPesanan && (diproses !== lastDiproses || menunggu !== lastMenunggu);

              lastDiproses = diproses;
              lastMaxId = maxId;
              lastMenunggu = menunggu;

              if (adaPesananBaru) {
                if (banner) {
                  if (bannerTeks) {
                    bannerTeks.textContent = 'Ada pesanan baru masuk! (' + diproses + ' pesanan perlu diproses)';
                  }
                  banner.style.display = 'flex';
                }
                if (suaraAktif) {
                  bunyikanNotif();
                }
                if (cfg.isPesanan) {
                  akanReload = true;
                  // Beri jeda 1,1 detik agar bunyi notifikasi selesai terdengar sebelum halaman dimuat ulang
                  setTimeout(function () {
                    window.location.reload();
                  }, 1100);
                }
              } else if (jumlahBerubahDiHalamanPesanan) {
                akanReload = true;
                window.location.reload();
              }
            })
            .catch(function () {})
            .finally(function () {
              sedangCek = false;
            });
        }

        // Cek otomatis setiap 10 detik & saat layar HP/tab kembali dibuka
        setInterval(cekPesananBaru, 10000);
        document.addEventListener('visibilitychange', function () {
          if (document.visibilityState === 'visible') {
            cekPesananBaru();
          }
        });
      })();
    </script>
  <?php endif; ?>
</body>
</html>