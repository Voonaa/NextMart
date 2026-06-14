<?php
$env = include 'c:/laragon/www/nexmart/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== Cookie Configurations ===\n";
$stmt = $pdo->query("SELECT * FROM core_config_data WHERE path LIKE 'web/cookie/%' OR path LIKE 'web/session/%'");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    echo "Path: {$row['path']} | Value: {$row['value']}\n";
}
echo "\n";
