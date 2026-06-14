<?php
$env = include 'c:/laragon/www/nexmart/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== Last 10 Orders ===\n";
try {
    $stmt = $pdo->query("SELECT entity_id, increment_id, customer_id, customer_email, grand_total, status, created_at FROM sales_order ORDER BY entity_id DESC LIMIT 10");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        echo "ID: {$row['entity_id']} | IncID: {$row['increment_id']} | CustID: " . ($row['customer_id'] ?? 'NULL') . " | Email: {$row['customer_email']} | Total: {$row['grand_total']} | Status: {$row['status']} | Created: {$row['created_at']}\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
echo "\n";
