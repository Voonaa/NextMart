<?php
/**
 * Script untuk mengkonfigurasi modul Rajaongkir di database Magento
 * Langsung simpan ke database tanpa test API (untuk environment localhost)
 */

$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO(
    "mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4",
    $db['username'],
    $db['password']
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$apiKey = 'JzOsONYn2c598fa7d87b737fknh8W1ZX';

// Konfigurasi yang akan disimpan ke database
$configs = [
    // Aktifkan carrier
    ['carriers/rajaongkir/active',           '1'],
    // API Key
    ['carriers/rajaongkir/api_key',          $apiKey],
    // Account type (starter)
    ['carriers/rajaongkir/account_type',     'starter'],
    // Kota asal: Kota Tangerang Selatan (ID: 457)
    ['carriers/rajaongkir/origin_city',      '457'],
    // Kurir yang diaktifkan
    ['carriers/rajaongkir/allowed_couriers', 'jne,pos,tiki'],
    // Title dan name
    ['carriers/rajaongkir/title',            'Pengiriman Kurir'],
    ['carriers/rajaongkir/name',             'Kurir Lokal Indonesia'],
    // Sort order
    ['carriers/rajaongkir/sort_order',       '10'],
    // Error message jika gagal
    ['carriers/rajaongkir/specificerrmsg',   'Maaf, pengiriman tidak tersedia ke area ini.'],
];

echo "=== Menyimpan konfigurasi RajaOngkir ke database ===\n";

$stmt = $pdo->prepare("
    INSERT INTO core_config_data (scope, scope_id, path, value)
    VALUES ('default', 0, :path, :value)
    ON DUPLICATE KEY UPDATE value = VALUES(value)
");

foreach ($configs as [$path, $value]) {
    $stmt->execute([':path' => $path, ':value' => $value]);
    echo "  [OK] {$path} = {$value}\n";
}

echo "\n=== Konfigurasi berhasil disimpan! ===\n";

// Verifikasi konfigurasi tersimpan
echo "\n=== Verifikasi konfigurasi tersimpan ===\n";
$rows = $pdo->query("SELECT path, value FROM core_config_data WHERE path LIKE 'carriers/rajaongkir/%' ORDER BY path")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    $displayValue = ($row['path'] === 'carriers/rajaongkir/api_key') ? substr($row['value'], 0, 8) . '...' : $row['value'];
    echo "  {$row['path']} = {$displayValue}\n";
}

echo "\n=== Flushing Magento cache ===\n";
passthru('php bin/magento cache:flush 2>&1');

echo "\n=== Selesai! ===\n";
echo "Modul RajaOngkir sudah dikonfigurasi dan siap digunakan.\n";
echo "API Key tersimpan: " . substr($apiKey, 0, 8) . "...\n";
echo "Kunjungi: Admin > Stores > Configuration > Sales > Shipping Methods\n";
