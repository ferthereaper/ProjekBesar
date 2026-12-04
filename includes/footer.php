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
</body>
</html>