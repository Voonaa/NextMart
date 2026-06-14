<?php
/**
 * Update homepage content directly via MySQLi (pure PDO, no Magento ORM)
 */

// Baca konfigurasi DB dari Magento env.php
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];

$host = $db['host'];
$user = $db['username'];
$pass = $db['password'];
$name = $db['dbname'];

echo "Connecting to MySQL: {$user}@{$host}/{$name}\n";

try {
    $pdo = new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected!\n";
} catch (Exception $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

// Baca konten HTML
$content = file_get_contents(__DIR__ . '/homepage_content.html');
echo "Content file size: " . strlen($content) . " bytes\n";

// Update langsung
$stmt = $pdo->prepare("UPDATE cms_page SET content = ?, content_heading = '', title = ?, is_active = 1, page_layout = '1column' WHERE identifier = 'home'");
$stmt->execute([
    $content,
    'NexMart Pet Shop - Toko Hewan Peliharaan Terlengkap'
]);

echo "Rows affected: " . $stmt->rowCount() . "\n";

// Verifikasi
$check = $pdo->query("SELECT page_id, title, LENGTH(content) as len, content_heading FROM cms_page WHERE identifier = 'home'")->fetch(PDO::FETCH_ASSOC);
echo "Verified:\n";
echo "  page_id: {$check['page_id']}\n";
echo "  title: {$check['title']}\n";
echo "  content_heading: '{$check['content_heading']}'\n";
echo "  content length: {$check['len']} chars\n";

if ($check['len'] < 5000) {
    echo "\nWARNING: Content masih terlalu pendek! Ada masalah.\n";
    
    // Coba cara lain - buat file SQL dan execute
    echo "Mencoba melalui file SQL...\n";
    $sqlFile = __DIR__ . '/update_home.sql';
    $escaped = str_replace("'", "''", $content);
    file_put_contents($sqlFile, "UPDATE cms_page SET content = '" . $escaped . "', content_heading = '' WHERE identifier = 'home';");
    echo "SQL file written: " . filesize($sqlFile) . " bytes\n";
} else {
    echo "\nSUCCESS! Content berhasil disimpan.\n";
}

// Flush cache via shell
echo "\nFlushing Magento cache...\n";
$output = shell_exec('cd ' . __DIR__ . ' && php bin/magento cache:flush 2>&1');
echo $output;

echo "\nDone! Buka http://nexmart.test/ dan tekan Ctrl+Shift+R\n";
