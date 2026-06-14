<?php
$env = include 'c:/laragon/www/nexmart/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== Last 10 Customers ===\n";
$stmt = $pdo->query("SELECT entity_id, email, group_id, created_at FROM customer_entity ORDER BY entity_id DESC LIMIT 10");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    echo "ID: {$row['entity_id']} | Email: {$row['email']} | Group: {$row['group_id']} | Created: {$row['created_at']}\n";
}
echo "\n";
