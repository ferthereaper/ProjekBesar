<?php
require_once __DIR__ . '/../../includes/functions.php';
wajib_peran('pembeli');
bersihkan_kedaluwarsa($pdo);

/**
 * Menentukan kelas CSS badge berdasarkan status pesanan.
 */
function kelas_badge_riwayat(string $status): string
{
    return match ($status) {
        'selesai'    => 'badge-success',
        'dibatalkan' => 'badge-danger',
        default      => 'badge-warning',
    };
}

$st = $pdo->prepare(
    'SELECT p.id, p.kode, p.lapak_id, p.created_at, p.total_harga, p.status, l.nama_lapak
     FROM ' . SQL_PESANAN . ' p
     JOIN ' . SQL_LAPAK . ' l ON l.id = p.lapak_id
     WHERE p.user_id = ?
     ORDER BY p.created_at DESC, p.id DESC
     LIMIT 50'
);
$st->execute([$_SESSION['user_id']]);
$daftar = $st->fetchAll();

// Cek apakah masih ada pesanan aktif (menunggu / diproses) yang perlu dipantau otomatis
$adaAktif = false;
foreach ($daftar as $row) {
    if (in_array($row['status'], ['menunggu', 'diproses'], true)) {
        $adaAktif = true;
        break;
    }
}

/* ============================================================
 * Endpoint JSON ringan untuk auto-update status (?cek=1)
 * ============================================================ */
if (($_GET['cek'] ?? '') === '1') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');

    $ringkas = [];
    foreach ($daftar as $row) {
        $status = (string) $row['status'];
        $ringkas[] = [
            'id'          => (int) $row['id'],
            'kode'        => (string) $row['kode'],
            'lapak'       => (string) $row['nama_lapak'],
            'status'      => $status,
            'label'       => label_status($status),
            'badge_class' => kelas_badge_riwayat($status),
            'cta_label'   => $status === 'menunggu' ? 'Bayar Sekarang' : 'Lihat Detail',
            'cta_class'   => $status === 'menunggu' ? 'btn-primary' : 'btn-secondary',
        ];
    }

    echo json_encode([
        'ok'        => true,
        'ada_aktif' => $adaAktif,
        'items'     => $ringkas,
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

$page_title = 'Riwayat Pesanan';
$tab_aktif  = 'riwayat';
include __DIR__ . '/../../includes/header.php';
?>
<style>
.riwayat-live-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    border-radius: 999px;
    background: rgba(245, 166, 35, 0.12);
    border: 1px solid rgba(245, 166, 35, 0.35);
    color: #f5a623;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.riwayat-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #f5a623;
    animation: riwayatPulse 1.6s infinite;
}

@keyframes riwayatPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.8); }
}

.riwayat-banner {
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 16px;
    margin-bottom: 18px;
    border-radius: 14px;
    background: rgba(34, 197, 94, 0.14);
    border: 1px solid rgba(34, 197, 94, 0.45);
    color: #dcfce7;
    font-size: 14px;
    line-height: 1.45;
}

.riwayat-banner.is-show {
    display: flex;
}

.riwayat-banner-close {
    background: transparent;
    border: 1px solid rgba(220, 252, 231, 0.35);
    color: #dcfce7;
    border-radius: 8px;
    padding: 4px 10px;
    font-size: 12px;
    cursor: pointer;
    flex-shrink: 0;
}

/* Tampilan Kartu Khusus Mobile */
.riwayat-mobile {
    display: none;
    flex-direction: column;
    gap: 12px;
}

.riwayat-card {
    background: rgba(255, 255, 255, 0.025);
    border: 1px solid var(--line, #332c24);
    border-radius: 16px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    transition: border-color 0.25s ease, background-color 0.25s ease;
}

.riwayat-card.is-updated {
    border-color: rgba(34, 197, 94, 0.65);
    background: rgba(34, 197, 94, 0.08);
}

.riwayat-card-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}

.riwayat-card-lapak {
    font-size: 16px;
    font-weight: 700;
    color: var(--text, #f5f2ef);
    margin: 0;
}

.riwayat-card-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px 10px;
    font-size: 12.5px;
    color: var(--muted, #9e958e);
}

.riwayat-card-kode {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    color: var(--text, #f5f2ef);
    opacity: 0.9;
}

.riwayat-card-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-top: 12px;
    border-top: 1px solid var(--line, #332c24);
}

.riwayat-card-total-label {
    display: block;
    font-size: 11.5px;
    color: var(--muted, #9e958e);
    margin-bottom: 2px;
}

.riwayat-card-total {
    font-size: 16px;
    font-weight: 800;
    color: #f5a623;
}

.riwayat-card-cta {
    padding: 9px 15px;
    font-size: 13px;
    white-space: nowrap;
}

@media (max-width: 768px) {
    .riwayat-desktop {
        display: none;
    }
    .riwayat-mobile {
        display: flex;
    }
}
</style>

<section class="page-heading">
    <div>
        <h1>Riwayat Pesanan</h1>
        <p>Pantau status pesananmu. Ambil langsung di lapak setelah status berubah menjadi <strong>Selesai</strong>.</p>
    </div>
    <?php if ($adaAktif): ?>
        <span id="riwayat-live-pill" class="riwayat-live-pill" title="Status pesanan diperbarui otomatis tiap 10 detik">
            <span class="riwayat-live-dot" aria-hidden="true"></span>
            <span>Pantau status otomatis</span>
        </span>
    <?php endif; ?>
</section>

<div id="banner-status-pembeli" class="riwayat-banner" role="status" aria-live="polite">
    <span id="banner-status-teks"></span>
    <button type="button" id="banner-status-tutup" class="riwayat-banner-close" aria-label="Tutup pemberitahuan">Tutup</button>
</div>

<?php if (!$daftar): ?>
    <section class="panel" style="text-align:center; padding:40px 20px;">
        <p class="muted" style="margin-bottom:16px;">Belum ada riwayat pesanan.</p>
        <a href="<?= e(url('api/pembeli/lapak.php')) ?>" class="btn-primary">Mulai Pesan di Lapak</a>
    </section>
<?php else: ?>
    <!-- TAMPILAN DESKTOP: TABEL 6 KOLOM -->
    <section class="panel riwayat-desktop">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No Pesanan</th>
                        <th>Lapak</th>
                        <th>Waktu</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $p):
                        $status   = (string) $p['status'];
                        $bayarUrl = url('api/pembeli/bayar.php?kode=' . urlencode((string) $p['kode']));
                        $ctaLabel = $status === 'menunggu' ? 'Bayar Sekarang' : 'Lihat Detail';
                        $ctaClass = $status === 'menunggu' ? 'btn-primary' : 'btn-secondary';
                    ?>
                        <tr data-pesanan-id="<?= (int) $p['id'] ?>" data-status="<?= e($status) ?>">
                            <td><strong><?= e($p['kode']) ?></strong></td>
                            <td><?= e($p['nama_lapak']) ?></td>
                            <td><?= e(waktu_wib($p['created_at'])) ?></td>
                            <td><strong><?= e(rupiah($p['total_harga'])) ?></strong></td>
                            <td>
                                <span class="badge <?= e(kelas_badge_riwayat($status)) ?>" data-role="badge">
                                    <?= e(label_status($status)) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= e($bayarUrl) ?>" class="<?= e($ctaClass) ?>" data-role="cta" style="padding:7px 12px; font-size:13px;">
                                    <?= e($ctaLabel) ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- TAMPILAN MOBILE: KARTU RINGKAS RAMAH JEMPOL -->
    <section class="riwayat-mobile" aria-label="Daftar riwayat pesanan">
        <?php foreach ($daftar as $p):
            $status   = (string) $p['status'];
            $bayarUrl = url('api/pembeli/bayar.php?kode=' . urlencode((string) $p['kode']));
            $ctaLabel = $status === 'menunggu' ? 'Bayar Sekarang' : 'Lihat Detail';
            $ctaClass = $status === 'menunggu' ? 'btn-primary' : 'btn-secondary';
        ?>
            <article class="riwayat-card" data-pesanan-id="<?= (int) $p['id'] ?>" data-status="<?= e($status) ?>">
                <div class="riwayat-card-head">
                    <h2 class="riwayat-card-lapak"><?= e($p['nama_lapak']) ?></h2>
                    <span class="badge <?= e(kelas_badge_riwayat($status)) ?>" data-role="badge">
                        <?= e(label_status($status)) ?>
                    </span>
                </div>

                <div class="riwayat-card-meta">
                    <span class="riwayat-card-kode"><?= e($p['kode']) ?></span>
                    <span>•</span>
                    <span><?= e(waktu_wib($p['created_at'])) ?></span>
                </div>

                <div class="riwayat-card-foot">
                    <div>
                        <span class="riwayat-card-total-label">Total Pembayaran</span>
                        <span class="riwayat-card-total"><?= e(rupiah($p['total_harga'])) ?></span>
                    </div>
                    <a href="<?= e($bayarUrl) ?>" class="<?= e($ctaClass) ?> riwayat-card-cta" data-role="cta">
                        <?= e($ctaLabel) ?>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php if ($adaAktif): ?>
<script>
(function () {
    const cekUrl = <?= json_encode(url('api/pembeli/riwayat.php?cek=1'), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;
    const banner = document.getElementById('banner-status-pembeli');
    const bannerTeks = document.getElementById('banner-status-teks');
    const bannerTutup = document.getElementById('banner-status-tutup');
    const livePill = document.getElementById('riwayat-live-pill');

    if (bannerTutup && banner) {
        bannerTutup.addEventListener('click', function () {
            banner.classList.remove('is-show');
        });
    }

    let sedangCek = false;
    let timerId = null;

    function perbaruiTampilanItem(item) {
        const nodes = document.querySelectorAll('[data-pesanan-id="' + item.id + '"]');
        let baruSelesai = false;

        nodes.forEach(function (el) {
            const statusLama = el.getAttribute('data-status') || '';
            if (statusLama === item.status) return;

            if (item.status === 'selesai' && statusLama !== 'selesai') {
                baruSelesai = true;
            }

            el.setAttribute('data-status', item.status);

            const badge = el.querySelector('[data-role="badge"]');
            if (badge) {
                badge.className = 'badge ' + item.badge_class;
                badge.textContent = item.label;
            }

            const cta = el.querySelector('[data-role="cta"]');
            if (cta) {
                const isMobileCta = cta.classList.contains('riwayat-card-cta');
                cta.className = item.cta_class + (isMobileCta ? ' riwayat-card-cta' : '');
                cta.textContent = item.cta_label;
            }

            if (el.classList.contains('riwayat-card')) {
                el.classList.add('is-updated');
            }
        });

        return baruSelesai;
    }

    function cekPembaruan() {
        if (sedangCek) return;
        sedangCek = true;

        fetch(cekUrl, {
            method: 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: { 'Accept': 'application/json' }
        })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(function (data) {
                if (!data || !data.ok || !Array.isArray(data.items)) return;

                const daftarBaruSelesai = [];
                data.items.forEach(function (item) {
                    if (perbaruiTampilanItem(item)) {
                        daftarBaruSelesai.push(item);
                    }
                });

                if (daftarBaruSelesai.length > 0 && banner && bannerTeks) {
                    const terbaru = daftarBaruSelesai[0];
                    bannerTeks.innerHTML = '<strong>Pesanan ' + terbaru.kode + '</strong> di <strong>' + terbaru.lapak + '</strong> sudah <strong>Selesai</strong>! Silakan ambil pesananmu di lapak.';
                    banner.classList.add('is-show');

                    if (navigator.vibrate) {
                        try { navigator.vibrate([200, 100, 200]); } catch (e) {}
                    }
                }

                // Hentikan polling otomatis bila sudah tidak ada pesanan yang menunggu/diproses
                if (!data.ada_aktif) {
                    if (timerId) {
                        clearInterval(timerId);
                        timerId = null;
                    }
                    if (livePill) {
                        livePill.style.display = 'none';
                    }
                }
            })
            .catch(function () {})
            .finally(function () {
                sedangCek = false;
            });
    }

    timerId = setInterval(cekPembaruan, 10000);
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible' && timerId) {
            cekPembaruan();
        }
    });
})();
</script>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>