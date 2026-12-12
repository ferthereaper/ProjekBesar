<?php
$mode = $mode ?? 'app';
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

  <?php if (!empty($penjual_notif_cfg)): ?>
  <script>
  (function () {
    const cfg = <?= json_encode($penjual_notif_cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const STORAGE_KEY = 'bsf_notif_suara';
    const state = {
      diproses: cfg.diproses,
      maxId: cfg.maxId,
      menunggu: cfg.menunggu
    };

    let audioCtx = null;

    function getAudioCtx() {
      const AC = window.AudioContext || window.webkitAudioContext;
      if (!AC) return null;
      if (!audioCtx) audioCtx = new AC();
      if (audioCtx.state === 'suspended') {
        audioCtx.resume().catch(function () {});
      }
      return audioCtx;
    }

    function suaraAktif() {
      try {
        return localStorage.getItem(STORAGE_KEY) === '1';
      } catch (e) {
        return false;
      }
    }

    function setSuaraAktif(aktif) {
      try {
        localStorage.setItem(STORAGE_KEY, aktif ? '1' : '0');
      } catch (e) {}
      perbaruiTombolSuara();
    }

    // Nada "ting-tong" ringan menggunakan Web Audio API tanpa file MP3
    function bunyikanTing() {
      const ctx = getAudioCtx();
      if (!ctx) return;
      const now = ctx.currentTime;
      const nada = [
        { freq: 880, start: 0, dur: 0.18 },
        { freq: 1174.66, start: 0.16, dur: 0.28 }
      ];
      nada.forEach(function (n) {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(n.freq, now + n.start);
        gain.gain.setValueAtTime(0.001, now + n.start);
        gain.gain.exponentialRampToValueAtTime(0.22, now + n.start + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.001, now + n.start + n.dur);
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(now + n.start);
        osc.stop(now + n.start + n.dur + 0.02);
      });
    }

    const btnSuara = document.getElementById('btn-suara-notif');
    function perbaruiTombolSuara() {
      if (!btnSuara) return;
      const aktif = suaraAktif();
      btnSuara.textContent = aktif ? '🔔 Suara Aktif' : '🔕 Aktifkan Suara';
      btnSuara.setAttribute('aria-pressed', aktif ? 'true' : 'false');
    }

    if (btnSuara) {
      perbaruiTombolSuara();
      btnSuara.addEventListener('click', function () {
        const next = !suaraAktif();
        setSuaraAktif(next);
        if (next) bunyikanTing();
      });
    }

    // Buka kunci AudioContext otomatis pada klik pertama di tab mana pun bila suara sudah diaktifkan
    if (suaraAktif()) {
      const unlock = function () {
        getAudioCtx();
        document.removeEventListener('pointerdown', unlock);
        document.removeEventListener('keydown', unlock);
      };
      document.addEventListener('pointerdown', unlock);
      document.addEventListener('keydown', unlock);
    }

    function perbaruiBadgeTab(jumlah) {
      const link = document.querySelector('a[href*="api/penjual/pesanan.php"]');
      if (!link) return;
      let badge = link.querySelector('.tab-count, .badge, span');
      if (jumlah > 0) {
        if (!badge) {
          badge = document.createElement('span');
          badge.className = 'tab-count';
          badge.style.marginLeft = '6px';
          link.appendChild(badge);
        }
        badge.textContent = String(jumlah);
        badge.style.display = '';
      } else if (badge) {
        badge.style.display = 'none';
      }
    }

    function tampilkanBanner(jumlah) {
      const banner = document.getElementById('banner-pesanan-baru');
      const teks = document.getElementById('banner-pesanan-teks');
      if (!banner || !teks) return;
      teks.textContent = 'Ada pesanan baru masuk! Total ' + jumlah + ' pesanan perlu diproses.';
      banner.style.display = 'flex';
    }

    let sedangCek = false;
    async function cekPesanan() {
      if (sedangCek || document.hidden) return;
      sedangCek = true;
      try {
        const res = await fetch(cfg.cekUrl, {
          credentials: 'same-origin',
          headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) return;
        const data = await res.json();
        if (!data || !data.ok) return;

        const adaPesananBaru = (data.diproses > state.diproses) || (data.max_id > state.maxId);
        const adaPerubahan   = (data.diproses !== state.diproses) || (data.menunggu !== state.menunggu);

        perbaruiBadgeTab(data.diproses);

        if (adaPesananBaru) {
          if (suaraAktif()) bunyikanTing();
          tampilkanBanner(data.diproses);
        }

        state.diproses = data.diproses;
        state.maxId    = data.max_id;
        state.menunggu = data.menunggu;

        // Di halaman Pesanan, muat ulang hanya jika jumlah berubah (beri jeda 1,2 detik agar suara selesai)
        if (cfg.isPesanan && (adaPesananBaru || adaPerubahan)) {
          setTimeout(function () {
            window.location.reload();
          }, adaPesananBaru ? 1200 : 300);
        }
      } catch (e) {
        // Abaikan gangguan jaringan sementara, coba lagi di siklus berikutnya
      } finally {
        sedangCek = false;
      }
    }

    setInterval(cekPesanan, 10000);
    document.addEventListener('visibilitychange', function () {
      if (!document.hidden) cekPesanan();
    });
  })();
  </script>
  <?php endif; ?>
</body>
</html>