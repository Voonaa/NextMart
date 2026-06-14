<?php
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Ambil CSS yang ada
$row = $pdo->query("SELECT value FROM core_config_data WHERE path = 'design/head/includes'")->fetch(PDO::FETCH_ASSOC);
$currentCss = $row['value'] ?? '';

// Patch override navigasi dengan selector sangat spesifik
$patch = <<<'PATCH'
<style>
/* ====================================================
   CRITICAL PATCH: Nav text GREEN — high specificity
   ==================================================== */

/* Force nav background putih bersih */
.nav-sections,
.nav-sections-item-content,
.nav-sections .section-item-content,
.navigation,
.page-header + .nav-sections {
  background: #FFFFFF !important;
  background-color: #FFFFFF !important;
}

/* Force teks nav HIJAU GELAP — terlihat jelas di background putih */
.navigation > ul > li > a,
.navigation > ul > li > strong,
.navigation ul li.level0 > a,
.navigation ul li.level0 > strong,
.nav-sections .navigation li.level0 > a,
.nav-sections .navigation li.level0 > strong {
  color: #1C3D35 !important;
  font-weight: 700 !important;
  font-size: 0.85rem !important;
  text-transform: uppercase !important;
  letter-spacing: 0.06em !important;
  padding: 15px 18px !important;
  display: flex !important;
  align-items: center !important;
  text-decoration: none !important;
  border-bottom: 3px solid transparent !important;
  transition: all 0.2s ease !important;
}

/* Hover & active state */
.navigation > ul > li > a:hover,
.navigation > ul > li > strong:hover,
.navigation ul li.level0 > a:hover,
.navigation ul li.level0.active > a,
.navigation ul li.level0.has-active > a {
  color: #1C3D35 !important;
  border-bottom-color: #C9954A !important;
  background: rgba(28,61,53,0.06) !important;
}

/* Garis bawah nav sebagai border separator */
.nav-sections {
  border-top: 1px solid #E0DBD4 !important;
  border-bottom: 2px solid #1C3D35 !important;
}

/* Submenu tetap charcoal/dark */
.navigation .submenu li a,
.navigation ul li .submenu li > a {
  color: #1A1A1A !important;
}
.navigation .submenu li a:hover {
  color: #1C3D35 !important;
  background: #F7F5F2 !important;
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
echo "[OK] Patch teks hijau nav tersimpan\n";

passthru('php bin/magento cache:flush 2>&1');
echo "\n[✅] Selesai — Ctrl+Shift+R\n";
