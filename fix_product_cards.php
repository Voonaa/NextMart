<?php
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$row = $pdo->query("SELECT value FROM core_config_data WHERE path = 'design/head/includes'")->fetch(PDO::FETCH_ASSOC);
$current = $row['value'] ?? '';

$patch = <<<'PATCH'
<style>
/* ════════════════════════════════════════════════
   FIX PRODUCT CARD — semua elemen selalu terlihat
   ════════════════════════════════════════════════ */

/* Card wrapper */
.product-item-info {
  display: flex !important;
  flex-direction: column !important;
  background: #fff !important;
  border-radius: 10px !important;
  border: 1px solid #E0DBD4 !important;
  overflow: visible !important;
  height: auto !important;
  min-height: 0 !important;
}

/* Image area */
.product-item .product-image-container,
.product-item .product-image-wrapper {
  display: block !important;
  overflow: hidden !important;
  border-radius: 10px 10px 0 0 !important;
  height: 185px !important;
  min-height: 185px !important;
  flex-shrink: 0 !important;
}
.product-item .product-image-photo {
  width: 100% !important;
  height: 185px !important;
  object-fit: cover !important;
  display: block !important;
}

/* Details wrapper */
.product-item-details {
  display: flex !important;
  flex-direction: column !important;
  padding: 12px 14px 14px !important;
  flex: 1 !important;
  overflow: visible !important;
}

/* Product name — SELALU tampil, warna hitam */
.product-item-name {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  margin-bottom: 6px !important;
  min-height: 40px !important;
}
.product-item-name a,
.product-item-name a:link,
.product-item-name a:visited {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  color: #1A1A1A !important;       /* HITAM — pasti terbaca */
  font-size: .87rem !important;
  font-weight: 600 !important;
  line-height: 1.4 !important;
  text-decoration: none !important;
  overflow: hidden !important;
  display: -webkit-box !important;
  -webkit-line-clamp: 2 !important;
  -webkit-box-orient: vertical !important;
}
.product-item-name a:hover { color: #1C3D35 !important; }

/* Price — SELALU tampil, warna hijau */
.product-item-details .price-box,
.product-item .price-box {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  margin: 6px 0 10px !important;
}
.product-item .price-box .price,
.product-item .price-box .price-wrapper .price {
  display: inline !important;
  visibility: visible !important;
  opacity: 1 !important;
  color: #1C3D35 !important;       /* HIJAU GELAP */
  font-size: 1rem !important;
  font-weight: 800 !important;
}

/* Actions wrapper — SELALU tampil, tidak perlu hover */
.product-item-actions {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  margin-top: auto !important;
  padding-top: 4px !important;
}
.product-item-actions .actions-primary,
.product-item-actions .actions-secondary {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
}

/* ADD TO CART button — SELALU tampil */
.product-item-actions .action.tocart,
.product-item-actions button.tocart,
.product-item-actions .action.primary,
.product-item .tocart {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  width: 100% !important;
  padding: 10px 14px !important;
  background: #1C3D35 !important;
  color: #FFFFFF !important;
  border: none !important;
  border-radius: 8px !important;
  font-size: .82rem !important;
  font-weight: 700 !important;
  font-family: 'Inter', sans-serif !important;
  cursor: pointer !important;
  text-align: center !important;
  text-transform: uppercase !important;
  letter-spacing: .04em !important;
  transition: background .2s ease, transform .15s ease !important;
  margin-top: 4px !important;
}
.product-item-actions .action.tocart:hover,
.product-item .tocart:hover {
  background: #2E5F52 !important;
  transform: translateY(-1px) !important;
}

/* Override Magento JS yang menyembunyikan button dengan opacity/display */
.product-item-actions .actions-primary > .action:not(.tocart) { display: none !important; }
.product-item .action.tocompare,
.product-item .action.towishlist {
  display: inline-flex !important;
  visibility: visible !important;
  opacity: 1 !important;
  color: #888 !important;
  font-size: .75rem !important;
}

/* Product grid layout */
.products-grid .product-items {
  display: grid !important;
  grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)) !important;
  gap: 18px !important;
  list-style: none !important;
  margin: 0 !important;
  padding: 0 !important;
}
.products-grid .product-item {
  width: auto !important;
  margin: 0 !important;
  padding: 0 !important;
  display: flex !important;
  flex-direction: column !important;
}
</style>

<script>
// Force semua product card elements selalu visible
(function(){
  function fixCards(){
    // Force product names visible
    document.querySelectorAll('.product-item-name a').forEach(function(a){
      a.style.setProperty('color','#1a1a1a','important');
      a.style.setProperty('visibility','visible','important');
      a.style.setProperty('opacity','1','important');
      a.style.setProperty('display','block','important');
    });
    // Force prices visible
    document.querySelectorAll('.product-item .price-box .price').forEach(function(p){
      p.style.setProperty('color','#1C3D35','important');
      p.style.setProperty('visibility','visible','important');
      p.style.setProperty('opacity','1','important');
    });
    // Force Add to Cart visible
    document.querySelectorAll('.product-item-actions .action.tocart, .product-item .tocart').forEach(function(btn){
      btn.style.setProperty('display','block','important');
      btn.style.setProperty('visibility','visible','important');
      btn.style.setProperty('opacity','1','important');
      btn.style.setProperty('background','#1C3D35','important');
      btn.style.setProperty('color','#ffffff','important');
      btn.style.setProperty('width','100%','important');
    });
    // Force actions wrapper visible
    document.querySelectorAll('.product-item-actions').forEach(function(el){
      el.style.setProperty('display','block','important');
      el.style.setProperty('visibility','visible','important');
      el.style.setProperty('opacity','1','important');
    });
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded', fixCards);
  else fixCards();
  window.addEventListener('load', fixCards);
  // Re-run setelah 1 detik (setelah Magento JS selesai load)
  setTimeout(fixCards, 800);
  setTimeout(fixCards, 1500);
})();
</script>
PATCH;

$newCss = $current . "\n" . $patch;
$stmt = $pdo->prepare("INSERT INTO core_config_data (scope, scope_id, path, value) VALUES ('default',0,:p,:v) ON DUPLICATE KEY UPDATE value=VALUES(value)");
$stmt->execute([':p' => 'design/head/includes', ':v' => $newCss]);
echo "[OK] Fix product card tersimpan\n";
passthru('php bin/magento cache:flush 2>&1');
echo "\n[✅] Selesai — Ctrl+Shift+R\n";
