<?php
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$row = $pdo->query("SELECT value FROM core_config_data WHERE path = 'design/head/includes'")->fetch(PDO::FETCH_ASSOC);
$currentCss = $row['value'] ?? '';

$patch = <<<'PATCH'
<style>
/* ====================================================
   FIX: Top bar "My Account" dropdown
   ==================================================== */

/* Dropdown container */
.panel.header .customer-welcome .customer-menu,
.panel.header .header.links .customer-menu,
.panel.header ul.header.links,
.panel.header .dropdown .dropdown-menu {
  background: #FFFFFF !important;
  border: 1px solid #E0DBD4 !important;
  border-radius: 8px !important;
  box-shadow: 0 8px 24px rgba(0,0,0,0.14) !important;
  padding: 6px 0 !important;
  min-width: 150px !important;
  z-index: 9999 !important;
}

/* All links inside top panel dropdown */
.panel.header .customer-welcome ul li a,
.panel.header .customer-welcome li a,
.panel.header .header.links li a,
.customer-menu li a,
.customer-welcome .customer-menu li a {
  color: #1A1A1A !important;       /* hitam — terbaca jelas */
  font-size: 0.85rem !important;
  font-weight: 500 !important;
  padding: 9px 18px !important;
  display: block !important;
  text-decoration: none !important;
  transition: all 0.2s ease !important;
  background: transparent !important;
  white-space: nowrap !important;
}
.panel.header .customer-welcome ul li a:hover,
.panel.header .header.links li a:hover,
.customer-welcome .customer-menu li a:hover {
  background: #F7F5F2 !important;
  color: #1C3D35 !important;
  padding-left: 22px !important;
}

/* "Welcome, Name!" text di top bar */
.panel.header .greet.welcome,
.panel.header .logged-in,
.panel.header .not-logged-in,
.panel.header .customer-welcome > .customer-name,
.panel.header .action.switch {
  color: rgba(255,255,255,0.85) !important;
  font-size: 0.78rem !important;
  font-weight: 500 !important;
  cursor: pointer !important;
}
.panel.header .action.switch:after {
  color: rgba(255,255,255,0.85) !important;
}

/* Sign Out / links lain di top bar */
.panel.header a,
.panel.header .header.links > li > a {
  color: rgba(255,255,255,0.82) !important;
  font-size: 0.78rem !important;
  text-decoration: none !important;
  transition: color 0.2s ease !important;
}
.panel.header a:hover,
.panel.header .header.links > li > a:hover {
  color: #FFFFFF !important;
}

/* Arrow icon next to welcome text */
.customer-welcome .action.switch:after {
  border-color: rgba(255,255,255,0.8) transparent transparent !important;
}
</style>
PATCH;

$newCss = $currentCss . "\n" . $patch;

$stmt = $pdo->prepare("
    INSERT INTO core_config_data (scope, scope_id, path, value)
    VALUES ('default', 0, :path, :value)
    ON DUPLICATE KEY UPDATE value = VALUES(value)
");
$stmt->execute([':path' => 'design/head/includes', ':value' => $newCss]);
echo "[OK] Patch dropdown 'My Account' tersimpan\n";

passthru('php bin/magento cache:flush 2>&1');
echo "\n[✅] Selesai — Ctrl+Shift+R\n";
