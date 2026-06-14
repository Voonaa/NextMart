<?php
/**
 * fix_cart_checkout.php
 * Memperbaiki masalah:
 * 1. cartId = 0 saat pelanggan baru mendaftar di checkout
 * 2. Braintree module error (tidak dikonfigurasi)
 * 3. Shipping methods tidak tampil untuk pelanggan baru
 */

$envFile = __DIR__ . '/app/etc/env.php';
$env = include $envFile;
$db = $env['db']['connection']['default'];

try {
    $pdo = new PDO(
        "mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4",
        $db['username'],
        $db['password']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Koneksi database berhasil\n";
} catch (Exception $e) {
    die("❌ Gagal koneksi database: " . $e->getMessage() . "\n");
}

$configs = [
    // Nonaktifkan Braintree (penyebab utama error checkout)
    'payment/paypal_braintree/active'                    => '0',
    'payment/braintree_googlepay/active'                 => '0',
    'payment/braintree_paypal/active'                    => '0',
    'payment/braintree_applepay/active'                  => '0',
    'payment/braintree_venmo/active'                     => '0',
    'payment/braintree_cc_vault/active'                  => '0',
    'payment/braintree_ach_direct_debit/active'          => '0',
    'payment/braintree_local_payment/active'             => '0',

    // Nonaktifkan PayPal (tidak dikonfigurasi, bisa menyebabkan error)
    'payment/paypal_express/active'                      => '0',
    'payment/payflowpro/active'                          => '0',
    'payment/payflow_link/active'                        => '0',
    'payment/hosted_pro/active'                          => '0',
    'payment/payflow_advanced/active'                    => '0',

    // Checkout: Aktifkan guest checkout
    'checkout/options/guest_checkout'                    => '1',

    // Aktifkan onepage checkout
    'checkout/options/onepage_checkout_enabled'          => '1',

    // Izinkan pembuatan akun di checkout
    'checkout/options/enable_guest_checkout_login'       => '1',

    // Jangan redirect ke login saat checkout
    'checkout/options/customer_must_be_logged'           => '0',

    // Session: pastikan session untuk cart benar
    'web/session/use_frontend_sid'                       => '0',
    'web/cookie/cookie_lifetime'                         => '86400',
    'web/cookie/cookie_path'                             => '/',
    'web/cookie/cookie_httponly'                         => '1',

    // Aktifkan flat rate sebagai fallback
    'carriers/flatrate/active'                           => '1',
    'carriers/flatrate/title'                            => 'Pengiriman Reguler',
    'carriers/flatrate/name'                             => 'Kurir Reguler',
    'carriers/flatrate/price'                            => '15000',

    // Transfer bank aktif
    'payment/banktransfer/active'                        => '1',
    'payment/banktransfer/title'                         => 'Transfer Bank Manual',
    'payment/banktransfer/instructions'                  => "Transfer ke salah satu rekening berikut:\n\nBank BCA: 4731644611\na/n Agus Parulian Marpaung\n\nDANA: 0895629350777\na/n Agus Parulian Marpaung\n\nSetelah transfer, konfirmasi melalui WhatsApp: 0895629350777",
];

$stmt = $pdo->prepare(
    "INSERT INTO core_config_data (scope, scope_id, path, value) VALUES ('default', 0, ?, ?)
     ON DUPLICATE KEY UPDATE value = VALUES(value)"
);

$successCount = 0;
foreach ($configs as $path => $value) {
    try {
        $stmt->execute([$path, $value]);
        echo "✅ Set: $path = $value\n";
        $successCount++;
    } catch (Exception $e) {
        echo "❌ Gagal set $path: " . $e->getMessage() . "\n";
    }
}

echo "\n";

// Fix orphaned quotes dengan customer_id yang invalid
$pdo->exec("UPDATE quote SET is_active = 0 WHERE items_count = 0 AND customer_id IS NOT NULL AND updated_at < NOW() - INTERVAL 1 HOUR");
echo "✅ Membersihkan quote kosong yang tidak aktif\n";

// Pastikan customer_group 'NOT LOGGED IN' ada dengan id 0
$stmt = $pdo->query("SELECT customer_group_id FROM customer_group WHERE customer_group_id = 0 LIMIT 1");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    $pdo->exec("INSERT INTO customer_group (customer_group_id, customer_group_code, tax_class_id) VALUES (0, 'NOT LOGGED IN', 3)");
    echo "✅ Membuat customer group 'NOT LOGGED IN'\n";
} else {
    echo "✅ Customer group 'NOT LOGGED IN' sudah ada\n";
}

// Pastikan customer_group 'General' ada dengan id 1
$stmt = $pdo->query("SELECT customer_group_id FROM customer_group WHERE customer_group_id = 1 LIMIT 1");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    $pdo->exec("INSERT INTO customer_group (customer_group_id, customer_group_code, tax_class_id) VALUES (1, 'General', 3)");
    echo "✅ Membuat customer group 'General'\n";
} else {
    echo "✅ Customer group 'General' sudah ada\n";
}

// Pastikan semua pelanggan yang tidak punya customer_group_id mendapatkan group 1
$pdo->exec("UPDATE customer_entity SET group_id = 1 WHERE group_id IS NULL OR group_id = 0");
echo "✅ Memperbarui customer_entity.group_id yang tidak valid\n";

echo "\n=== Selesai ===\n";
echo "Total konfigurasi yang diset: $successCount\n";
echo "\nJalankan: php bin/magento cache:flush\n";
