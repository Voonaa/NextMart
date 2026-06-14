<?php
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get full flatrate config
echo "=== Flat Rate Full Config ===\n";
$rows = $pdo->query("SELECT path, value FROM core_config_data WHERE path LIKE 'carriers/flatrate/%' ORDER BY path")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    echo $r['path'] . ' = ' . $r['value'] . "\n";
}

// Get full current head/includes CSS
echo "\n=== Current Custom CSS (first 3000 chars) ===\n";
$row = $pdo->query("SELECT value FROM core_config_data WHERE path = 'design/head/includes'")->fetch(PDO::FETCH_ASSOC);
echo substr($row['value'] ?? '', 0, 3000) . "\n";
