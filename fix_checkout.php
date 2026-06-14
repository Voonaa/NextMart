<?php
/**
 * Fix Checkout Error: "such entity with cartId = 0"
 * Penyebab: session rusak, quote tidak aktif, atau config checkout salah
 */
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== FIX CHECKOUT: cartId = 0 ===\n\n";

// 1. Cek dan aktifkan semua konfigurasi checkout yang diperlukan
echo "--- 1. Konfigurasi Checkout ---\n";
$checkoutConfigs = [
    // Checkout
    ['checkout/options/onepage_checkout_enabled',  '1'],
    ['checkout/options/guest_checkout',            '1'],
    ['checkout/options/enable_agreements',         '0'],
    
    // Cart
    ['checkout/cart/delete_quote_after',           '30'],  // 30 hari
    ['checkout/cart/redirect_to_cart',             '0'],
    ['checkout/cart_link/use_qty',                 '1'],
    ['checkout/sidebar/display',                   '1'],
    ['checkout/sidebar/count',                     '5'],

    // Shipping — pastikan flat rate aktif
    ['carriers/flatrate/active',                   '1'],
    ['carriers/flatrate/title',                    'Biaya Pengiriman'],
    ['carriers/flatrate/name',                     'Jasa Kurir (JNE / J&T / GoSend)'],
    ['carriers/flatrate/price',                    '15000'],
    ['carriers/flatrate/type',                     'O'],   // per order, bukan per item
    ['carriers/flatrate/handling_type',            'F'],
    ['carriers/flatrate/sallowspecific',           '0'],
    ['carriers/flatrate/sort_order',               '10'],

    // Free shipping — aktifkan untuk semua order
    ['carriers/freeshipping/active',               '1'],
    ['carriers/freeshipping/title',                'Pengiriman'],
    ['carriers/freeshipping/name',                 'Gratis Ongkir (Testing)'],
    ['carriers/freeshipping/free_shipping_subtotal','0'],
    ['carriers/freeshipping/sallowspecific',       '0'],
    ['carriers/freeshipping/sort_order',           '1'],

    // Matikan RajaOngkir (tidak bisa di localhost)
    ['carriers/rajaongkir/active',                 '0'],
    
    // Payment — bank transfer
    ['payment/banktransfer/active',                '1'],
    ['payment/banktransfer/title',                 'Transfer Bank Manual'],
    ['payment/banktransfer/order_status',          'pending'],
    ['payment/banktransfer/sort_order',            '1'],

    // Tax — non-aktifkan untuk simplify checkout
    ['tax/calculation/price_includes_tax',         '0'],
    ['tax/calculation/shipping_includes_tax',      '0'],
    ['tax/display/type',                           '1'],   // excluding tax
    ['tax/display/shipping',                       '1'],

    // Session
    ['web/cookie/cookie_lifetime',                 '86400'],
    ['web/session/use_frontend_sid',               '1'],
];

$stmt = $pdo->prepare("INSERT INTO core_config_data (scope,scope_id,path,value) VALUES('default',0,:p,:v) ON DUPLICATE KEY UPDATE value=VALUES(value)");
foreach ($checkoutConfigs as [$path, $value]) {
    $stmt->execute([':p' => $path, ':v' => $value]);
    echo "  [OK] $path = $value\n";
}

// 2. Aktifkan kembali quote yang stuck
echo "\n--- 2. Reaktifkan Quote yang stuck (cartId = 0 fix) ---\n";
$stuck = $pdo->exec("UPDATE quote SET is_active = 1 WHERE is_active = 0 AND items_count > 0 AND customer_id IS NOT NULL");
echo "  [OK] $stuck quote customer direaktifkan\n";

$stuckGuest = $pdo->exec("UPDATE quote SET is_active = 1 WHERE is_active = 0 AND items_count > 0 AND customer_id IS NULL AND updated_at > DATE_SUB(NOW(), INTERVAL 1 DAY)");
echo "  [OK] $stuckGuest quote guest (hari ini) direaktifkan\n";

// 3. Hapus quote lama yang expired (lebih dari 30 hari)
echo "\n--- 3. Bersihkan quote lama ---\n";
$deleted = $pdo->exec("DELETE FROM quote WHERE updated_at < DATE_SUB(NOW(), INTERVAL 30 DAY) AND is_active = 0");
echo "  [OK] $deleted quote lama dihapus\n";

// 4. Cek jumlah quote aktif saat ini
echo "\n--- 4. Status Quote Aktif ---\n";
$quotes = $pdo->query("SELECT COUNT(*) as total, SUM(items_count) as items FROM quote WHERE is_active = 1")->fetch(PDO::FETCH_ASSOC);
echo "  Active quotes: {$quotes['total']}, Total items: {$quotes['items']}\n";

// 5. Hapus session files yang rusak
echo "\n--- 5. Bersihkan session files ---\n";
$sessionDir = __DIR__ . '/var/session';
if (is_dir($sessionDir)) {
    $sessionFiles = glob($sessionDir . '/sess_*');
    $count = 0;
    foreach ($sessionFiles as $file) {
        if (filemtime($file) < time() - 3600) { // Hapus session > 1 jam
            @unlink($file);
            $count++;
        }
    }
    echo "  [OK] $count session file lama dihapus dari var/session/\n";
} else {
    echo "  [OK] Session dir tidak ditemukan (mungkin pakai Redis/database)\n";
}

// 6. Flush semua cache
echo "\n--- 6. Flush Cache ---\n";
passthru('php bin/magento cache:flush 2>&1');

echo "\n=== ✅ SEMUA FIX SELESAI ===\n\n";
echo "INSTRUKSI UNTUK ANDA:\n";
echo "─────────────────────────────────────────────────────\n";
echo "1. BUKA TAB INCOGNITO baru (Ctrl+Shift+N)\n";
echo "2. Kunjungi http://nexmart.test/\n";
echo "3. Tambah produk ke keranjang\n";
echo "4. Klik 'Proceed to Checkout'\n";
echo "5. Isi email dan alamat\n";
echo "6. Pilih 'Gratis Ongkir (Testing)' atau 'Jasa Kurir'\n";
echo "7. Pilih 'Transfer Bank Manual'\n";
echo "8. Klik 'Place Order'\n";
echo "─────────────────────────────────────────────────────\n";
echo "\nJika masih error, COBA CLEAR COOKIES browser Anda:\n";
echo "Chrome: Ctrl+Shift+Delete → Cookies → Clear\n";
