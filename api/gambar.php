<?php
/**
 * Menampilkan gambar dari database: api/gambar.php?jenis=menu|lapak|qris&id=123
 * Publik (dilihat pembeli/tamu). Tidak memakai session agar ringan.
 */
require_once __DIR__ . '/../includes/koneksi.php';

// Daftar putih: nama tabel/kolom di bawah ini aman disisipkan ke SQL
$peta = [
    'menu'  => ['menu', 'id_menu', 'gambar', 'gambar_mime'],
    'lapak' => ['pedagang', 'id_pedagang', 'logo', 'logo_mime'],
    'qris'  => ['pedagang', 'id_pedagang', 'qris', 'qris_mime'],
];

// Daftar putih MIME gambar raster yang aman (menolak image/svg+xml, text/html, dll.)
$mimeAman = [
    'image/jpeg',
    'image/png',
    'image/webp',
    'image/gif',
];

$jenis = (string) ($_GET['jenis'] ?? '');
$id = (int) ($_GET['id'] ?? 0);
if (!isset($peta[$jenis]) || $id <= 0) {
    http_response_code(404);
    exit;
}
[$tabel, $pk, $kolom, $kolomMime] = $peta[$jenis];

$st = $pdo->prepare("SELECT md5($kolom) AS etag, $kolomMime AS mime FROM $tabel WHERE $pk = ? AND $kolom IS NOT NULL");
$st->execute([$id]);
$meta = $st->fetch();
if (!$meta) {
    http_response_code(404);
    exit;
}

// Validasi MIME yang tersimpan di database
$mime = strtolower(trim((string) ($meta['mime'] ?? '')));
if (!in_array($mime, $mimeAman, true)) {
    http_response_code(415);
    exit;
}

$etag = '"' . $meta['etag'] . '"';
header('ETag: ' . $etag);
header('Cache-Control: public, no-cache'); // browser cek ETag dulu; 304 jika gambar belum berubah
if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
    http_response_code(304);
    exit;
}

$st = $pdo->prepare("SELECT $kolom FROM $tabel WHERE $pk = ?");
$st->execute([$id]);
$biner = $st->fetchColumn();
if ($biner === false) {
    http_response_code(404);
    exit;
}
if (is_resource($biner)) {
    $biner = stream_get_contents($biner);
}
$biner = (string) $biner;

// Verifikasi ulang MIME asli langsung dari isi biner (mencegah MIME spoofing)
if (class_exists('finfo')) {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeAsli = strtolower((string) $finfo->buffer($biner));
    if (!in_array($mimeAsli, $mimeAman, true)) {
        http_response_code(415);
        exit;
    }
    $mime = $mimeAsli;
}

header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; sandbox");
header('Content-Length: ' . strlen($biner));
echo $biner;