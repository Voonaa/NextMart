<?php
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$row = $pdo->query("SELECT value FROM core_config_data WHERE path = 'design/head/includes'")->fetch(PDO::FETCH_ASSOC);
$current = $row['value'] ?? '';

$patch = <<<'PATCH'
<style>
/* ═══════════════════════════════════════════════════
   FIX: Header layout — Logo | SEARCH CENTER | Cart
   ═══════════════════════════════════════════════════ */

.page-header .header.content {
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  padding: 0 36px !important;
  height: 66px !important;
  gap: 0 !important;
  max-width: 1400px !important;
  margin: 0 auto !important;
  background: #fff !important;
  position: relative !important;
}

/* Logo — kiri, fixed width */
.page-header .header.content .logo {
  flex: 0 0 auto !important;
  margin: 0 !important;
  order: 1 !important;
  z-index: 2 !important;
}

/* Search — TENGAH (absolute center) */
.page-header .header.content .block-search {
  position: absolute !important;
  left: 50% !important;
  transform: translateX(-50%) !important;
  width: 420px !important;
  max-width: calc(100% - 340px) !important;
  margin: 0 !important;
  order: 2 !important;
  z-index: 1 !important;
}

/* Cart + minicart — kanan, fixed */
.page-header .header.content .minicart-wrapper {
  flex: 0 0 auto !important;
  margin-left: auto !important;
  order: 3 !important;
  z-index: 2 !important;
}

/* Sembunyikan elemen lain yang tidak perlu di header content */
.page-header .header.content .authorization-link { order: 3 !important; }
.page-header .header.content .customer-welcome { order: 3 !important; }

/* ═══════════════════════════════════════════════════
   FIX: Mini Cart — Subtotal di kanan
   ═══════════════════════════════════════════════════ */

/* Header mini cart: items kiri, subtotal kanan */
.minicart-wrapper .block-minicart .block-content > .items-total,
.minicart-wrapper .items-total {
  float: left !important;
  font-size: .85rem !important;
  color: #555 !important;
  font-weight: 600 !important;
  line-height: 1.5 !important;
}

.minicart-wrapper .block-minicart .subtotal,
.minicart-wrapper .subtotal {
  float: right !important;
  text-align: right !important;
  font-size: .85rem !important;
  color: #1A1A1A !important;
  font-weight: 700 !important;
}
.minicart-wrapper .subtotal .label {
  color: #555 !important;
  font-weight: 500 !important;
  margin-right: 4px !important;
}
.minicart-wrapper .subtotal .price-wrapper .price {
  color: #1C3D35 !important;
  font-weight: 800 !important;
  font-size: .95rem !important;
}

/* Clear float setelah items-total dan subtotal */
.minicart-wrapper .block-minicart .block-content::after {
  content: '' !important;
  display: table !important;
  clear: both !important;
}

/* Mini cart container */
.minicart-wrapper .block-minicart {
  background: #fff !important;
  border: 1px solid #E0DBD4 !important;
  border-radius: 12px !important;
  box-shadow: 0 8px 32px rgba(0,0,0,0.14) !important;
  padding: 0 !important;
  min-width: 320px !important;
  max-width: 360px !important;
}
.minicart-wrapper .block-minicart .block-title {
  display: none !important; /* Hilangkan title duplikat */
}

/* Mini cart info bar (items count + subtotal) */
.minicart-wrapper .block-minicart #minicart-content-wrapper {
  padding: 16px 20px 0 !important;
}
.minicart-wrapper .block-minicart .items-total {
  font-size: .82rem !important;
  color: #777 !important;
  font-weight: 500 !important;
}
.minicart-wrapper .block-minicart .items-total .count {
  font-weight: 700 !important;
  color: #1C3D35 !important;
}

/* Proceed to Checkout button */
.minicart-wrapper .block-minicart .actions .primary .action.checkout,
.minicart-wrapper .actions .checkout {
  display: block !important;
  width: 100% !important;
  padding: 13px !important;
  background: #1C3D35 !important;
  color: #fff !important;
  border: none !important;
  border-radius: 8px !important;
  font-size: .9rem !important;
  font-weight: 700 !important;
  font-family: 'Inter', sans-serif !important;
  cursor: pointer !important;
  text-align: center !important;
  text-decoration: none !important;
  letter-spacing: .03em !important;
  transition: background .2s !important;
  margin-bottom: 6px !important;
}
.minicart-wrapper .actions .checkout:hover { background: #2E5F52 !important; }

/* View and Edit Cart link */
.minicart-wrapper .block-minicart .actions .secondary a {
  display: block !important;
  text-align: center !important;
  color: #1C3D35 !important;
  font-size: .82rem !important;
  font-weight: 600 !important;
  padding: 8px !important;
  text-decoration: none !important;
  border-top: 1px solid #E0DBD4 !important;
  margin-top: 8px !important;
  transition: color .2s !important;
}
.minicart-wrapper .block-minicart .actions .secondary a:hover { color: #C9954A !important; }

/* Mini cart product items */
.minicart-wrapper .minicart-items .product-item {
  border-bottom: 1px solid #F0EDE8 !important;
  padding: 14px 20px !important;
  margin: 0 !important;
}
.minicart-wrapper .minicart-items .product-item:last-child { border-bottom: none !important; }
.minicart-wrapper .minicart-items .product-image-wrapper { width: 70px !important; height: 70px !important; border-radius: 8px !important; overflow: hidden !important; flex-shrink: 0 !important; }
.minicart-wrapper .minicart-items .product-image-photo { width: 70px !important; height: 70px !important; object-fit: cover !important; }
.minicart-wrapper .minicart-items .product-item-details { padding-left: 12px !important; }
.minicart-wrapper .minicart-items .product-item-name a { color: #1A1A1A !important; font-size: .87rem !important; font-weight: 600 !important; text-decoration: none !important; line-height: 1.4 !important; }
.minicart-wrapper .minicart-items .price-minicart .price { color: #1C3D35 !important; font-weight: 700 !important; font-size: .9rem !important; }

/* Close button */
.minicart-wrapper .block-minicart #btn-minicart-close {
  color: #999 !important;
  font-size: 20px !important;
  background: none !important;
  border: none !important;
  cursor: pointer !important;
  padding: 4px !important;
}
.minicart-wrapper .block-minicart #btn-minicart-close:hover { color: #333 !important; }
</style>
PATCH;

$newCss = $current . "\n" . $patch;
$stmt = $pdo->prepare("INSERT INTO core_config_data (scope,scope_id,path,value) VALUES('default',0,:p,:v) ON DUPLICATE KEY UPDATE value=VALUES(value)");
$stmt->execute([':p'=>'design/head/includes', ':v'=>$newCss]);
echo "[OK] Header + minicart fix tersimpan\n";
passthru('php bin/magento cache:flush 2>&1');
echo "\n[✅] Selesai — Ctrl+Shift+R\n";
