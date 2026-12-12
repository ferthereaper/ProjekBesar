<?php
require_once __DIR__ . '/../../includes/functions.php';
wajib_peran('penjual');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$lapak = lapak_saya($pdo);
if (!$lapak) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'diproses' => 0, 'max_id' => 0, 'menunggu' => 0]);
    exit;
}

try {
    $st = $pdo->prepare(
        "SELECT
            COUNT(*) FILTER (WHERE status_pesanan = 'diproses') AS diproses,
            COALESCE(MAX(id_pesanan) FILTER (WHERE status_pesanan = 'diproses'), 0) AS max_id,
            COUNT(*) FILTER (WHERE status_pesanan = 'menunggu') AS menunggu
         FROM pesanan
         WHERE id_pedagang = ? AND status_pesanan IN ('diproses', 'menunggu')"
    );
    $st->execute([$lapak['id']]);
    $row = $st->fetch();

    echo json_encode([
        'ok'       => true,
        'diproses' => (int) ($row['diproses'] ?? 0),
        'max_id'   => (int) ($row['max_id'] ?? 0),
        'menunggu' => (int) ($row['menunggu'] ?? 0),
    ]);
} catch (Throwable $e) {
    error_log('pesanan_cek: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false]);
}