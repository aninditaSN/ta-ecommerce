<?php
// Panggil konfigurasi Pusher utama
require_once __DIR__ . '/../config_pusher.php';

/**
 * Kirim notifikasi realtime ke semua client admin.
 *
 * @param string $event  Nama event (misal: 'pesanan_baru', 'status_update')
 * @param array  $data   Data tambahan (misal: ['id' => 10, 'status' => 'Dikirim'])
 */
function triggerPusher($event, $data = [])
{
    global $pusher;

    try {
        $pusher->trigger('tokoindah-channel', $event, $data);
    } catch (Exception $e) {
        error_log('⚠️ Gagal trigger Pusher: ' . $e->getMessage());
        file_put_contents(__DIR__ . '/../pusher_error.log', date('Y-m-d H:i:s') . " | " . $e->getMessage() . "\n", FILE_APPEND);
    }
}
