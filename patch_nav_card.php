<?php
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Ambil CSS yang ada
$row = $pdo->query("SELECT value FROM core_config_data WHERE path = 'design/head/includes'")->fetch(PDO::FETCH_ASSOC);
$currentCss = $row['value'] ?? '';

// Tambahkan patch CSS di akhir (override spesifik)
$patch = <<<'PATCH'
<style>
/* ── PATCH: Nav "PET SHOP" text → green (gold to forest green) ── */
.navigation > ul > li > a,
.navigation > ul > li > strong {
  color: rgba(255,255,255,0.92) !important;
}
/* Specifically override any link/text that has class active or category name */
.navigation > ul > li.level0 > a,
.navigation > ul > li.level0 > strong {
  color: #A8E6B0 !important; /* light green text on dark green bg */
  font-weight: 700 !important;
}
.navigation > ul > li.level0 > a:hover,
.navigation > ul > li.level0.active > a,
.navigation > ul > li.level0.has-active > a {
  color: #FFFFFF !important;
  border-bottom-color: #A8E6B0 !important;
  background: rgba(168,230,176,0.12) !important;
}

/* ── PATCH: Product card – no overflow hidden, full card visible ── */
.products-grid .product-item,
.product-item {
  overflow: visible !important;
  display: flex !important;
  flex-direction: column !important;
}
.products-grid .product-item-info,
.product-item-info {
  overflow: visible !important;
  display: flex !important;
  flex-direction: column !important;
  height: 100% !important;
  border-radius: 12px !important;
  border: 1px solid #E6E1D8 !important;
  background: #FFFFFF !important;
  transition: all 0.25s ease !important;
}
.products-grid .product-item-info:hover,
.product-item-info:hover {
  transform: translateY(-4px) !important;
  box-shadow: 0 12px 36px rgba(0,0,0,0.12) !important;
  border-color: rgba(28,61,53,0.3) !important;
  overflow: visible !important;
}
.product-item-details {
  padding: 14px 16px 18px !important;
  display: flex !important;
  flex-direction: column !important;
  flex: 1 !important;
}
.product-item-name {
  flex: 1 !important;
  margin-bottom: 6px !important;
}
.product-item-name a {
  color: #2D2D2D !important;
  font-size: 0.88rem !important;
  font-weight: 600 !important;
  text-decoration: none !important;
  line-height: 1.4 !important;
  display: -webkit-box !important;
  -webkit-line-clamp: 2 !important;
  -webkit-box-orient: vertical !important;
  overflow: hidden !important;
}
.product-item-name a:hover { color: #1C3D35 !important; }

.price-box {
  margin: 8px 0 !important;
}
.price-box .price {
  color: #1C3D35 !important;
  font-size: 1.05rem !important;
  font-weight: 800 !important;
}

/* Add to Cart button - ALWAYS fully visible */
.product-item-actions {
  margin-top: auto !important;
  padding-top: 10px !important;
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
}
.product-item-actions .actions-primary {
  display: block !important;
  width: 100% !important;
}
.product-item-actions .action.tocart,
.product-item-actions .action.primary {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  width: 100% !important;
  background: #1C3D35 !important;
  color: #FFFFFF !important;
  border: none !important;
  border-radius: 8px !important;
  padding: 10px 14px !important;
  font-size: 0.83rem !important;
  font-weight: 600 !important;
  font-family: 'Inter', sans-serif !important;
  cursor: pointer !important;
  text-align: center !important;
  transition: all 0.25s ease !important;
  letter-spacing: 0.02em !important;
  margin: 0 !important;
}
.product-item-actions .action.tocart:hover,
.product-item-actions .action.primary:hover {
  background: #2E5F52 !important;
  transform: translateY(-1px) !important;
}

/* Fix grid layout - konsisten tiap baris */
.products-grid .product-items {
  display: grid !important;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)) !important;
  gap: 20px !important;
  margin: 0 !important;
  padding: 0 !important;
  list-style: none !important;
}
.products-grid .product-item {
  width: 100% !important;
  margin: 0 !important;
  padding: 0 !important;
}
/* Override Magento default width inline styles */
.products-grid .product-item { width: auto !important; }

/* Pastikan foto produk tidak overflow */
.product-image-wrapper {
  border-radius: 12px 12px 0 0 !important;
  overflow: hidden !important;
}
.product-image-photo {
  width: 100% !important;
  height: 200px !important;
  object-fit: cover !important;
  display: block !important;
}

/* ── Category page toolbar ── */
.toolbar { 
  background: #FFFFFF !important; 
  border: 1px solid #E6E1D8 !important; 
  border-radius: 8px !important; 
  padding: 10px 16px !important; 
  margin-bottom: 20px !important;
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
echo "[OK] Patch CSS tersimpan\n";

passthru('php bin/magento cache:flush 2>&1');
echo "\n[✅] Selesai! Tekan Ctrl+Shift+R di browser\n";
