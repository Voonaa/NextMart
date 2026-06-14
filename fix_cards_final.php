<?php
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get existing CSS (the clean v8 base)
$row = $pdo->query("SELECT value FROM core_config_data WHERE path = 'design/head/includes'")->fetch(PDO::FETCH_ASSOC);
$current = $row['value'] ?? '';

// Append the definitive product card fix
$patch = <<<'ENDPATCH'
<style>
/* ══════════════════════════════════════════════════════
   PRODUCT CARD DEFINITIVE FIX
   Hapus hover-overlay Magento Luma, tampilkan semua
   elemen secara permanen: gambar, nama, harga, tombol
   ══════════════════════════════════════════════════════ */

/* 1. Disable Luma hover overlay — buang absolute positioning */
.product-item-inner {
  position: static !important;
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  padding: 0 !important;
  margin: 0 !important;
  background: transparent !important;
  box-shadow: none !important;
}

/* 2. Card layout: flex column, semua elemen stack ke bawah */
.products-grid .product-item { width: auto !important; margin: 0 !important; padding: 0 !important; }
.products-grid .product-items {
  display: grid !important;
  grid-template-columns: repeat(auto-fill, minmax(205px, 1fr)) !important;
  gap: 16px !important;
  list-style: none !important;
  margin: 0 !important;
  padding: 0 !important;
}

.product-item-info {
  display: flex !important;
  flex-direction: column !important;
  background: #fff !important;
  border: 1px solid #E0DBD4 !important;
  border-radius: 10px !important;
  overflow: hidden !important;
  transition: transform .22s ease, box-shadow .22s ease !important;
  height: 100% !important;
}
.product-item-info:hover {
  transform: translateY(-3px) !important;
  box-shadow: 0 10px 28px rgba(0,0,0,.11) !important;
  border-color: rgba(28,61,53,.25) !important;
}

/* 3. Image — fixed height, no hover overlay */
.product-item .product-image-container { display: block !important; width: 100% !important; }
.product-item .product-image-wrapper {
  display: block !important;
  height: 185px !important;
  min-height: 185px !important;
  max-height: 185px !important;
  overflow: hidden !important;
  padding-bottom: 0 !important;
  position: relative !important;
}
.product-item .product-image-photo {
  width: 100% !important;
  height: 185px !important;
  object-fit: cover !important;
  display: block !important;
  position: static !important;
}

/* 4. Details wrapper */
.product-item-details {
  display: flex !important;
  flex-direction: column !important;
  flex: 1 !important;
  padding: 12px 14px 14px !important;
  overflow: visible !important;
}

/* 5. Product name — ALWAYS visible, dark text */
.product-item-name,
.product-item-name a,
.product-item-name a:link,
.product-item-name a:visited {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  color: #1A1A1A !important;
  font-size: .87rem !important;
  font-weight: 600 !important;
  line-height: 1.45 !important;
  text-decoration: none !important;
  margin-bottom: 6px !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
  -webkit-line-clamp: 2 !important;
  -webkit-box-orient: vertical !important;
  min-height: 2.5em !important;
}
.product-item-name { -webkit-box-orient: vertical !important; }

/* 6. Price — ALWAYS visible */
.product-item .price-box {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  margin: 4px 0 10px !important;
}
.product-item .price-box .price,
.product-item .price-box .price-wrapper .price,
.product-item .price-box .price-excluding-tax .price,
.product-item .price-box .price-including-tax .price {
  display: inline !important;
  visibility: visible !important;
  opacity: 1 !important;
  color: #1C3D35 !important;
  font-size: 1.02rem !important;
  font-weight: 800 !important;
}

/* 7. Actions — ALWAYS visible, static position */
.product-item-actions,
.product-item .product-item-actions {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  position: static !important;
  margin-top: auto !important;
  padding: 0 !important;
  background: transparent !important;
}
.product-item-actions .actions-primary {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
}

/* 8. ADD TO CART BUTTON — always visible, green */
.product-item-actions .action.tocart,
.product-item .action.tocart,
.actions-primary > .action.tocart {
  display: block !important;
  visibility: visible !important;
  opacity: 1 !important;
  width: 100% !important;
  padding: 11px 10px !important;
  background: #1C3D35 !important;
  color: #ffffff !important;
  border: none !important;
  border-radius: 8px !important;
  font-size: .82rem !important;
  font-weight: 700 !important;
  font-family: 'Inter', sans-serif !important;
  cursor: pointer !important;
  text-align: center !important;
  text-transform: uppercase !important;
  letter-spacing: .04em !important;
  transition: background .2s, transform .15s !important;
}
.product-item-actions .action.tocart:hover { background: #2E5F52 !important; transform: translateY(-1px) !important; }

/* 9. Wishlist/compare icons di bawah tombol */
.product-item-actions .actions-secondary {
  display: flex !important;
  visibility: visible !important;
  gap: 8px !important;
  margin-top: 8px !important;
}
.product-item-actions .actions-secondary .action {
  color: #999 !important;
  font-size: .72rem !important;
  background: none !important;
  border: none !important;
  cursor: pointer !important;
  transition: color .2s !important;
}
.product-item-actions .actions-secondary .action:hover { color: #1C3D35 !important; }

/* 10. Remove all hover-based show/hide rules from Luma */
.product-item .product-item-inner .product-item-actions { display: block !important; }
</style>

<script>
(function(){
  'use strict';
  function fixCards(){
    // Force all product item inner elements to be static/visible
    var items = document.querySelectorAll('.product-item-info');
    items.forEach(function(info){
      // Make product-item-inner always visible
      var inner = info.querySelector('.product-item-inner');
      if(inner){
        inner.style.setProperty('position','static','important');
        inner.style.setProperty('display','block','important');
        inner.style.setProperty('visibility','visible','important');
        inner.style.setProperty('opacity','1','important');
        inner.style.setProperty('background','transparent','important');
        inner.style.setProperty('box-shadow','none','important');
        inner.style.setProperty('padding','0','important');
      }
      // Force product name visible
      var nameLinks = info.querySelectorAll('.product-item-name a');
      nameLinks.forEach(function(a){
        a.style.setProperty('color','#1a1a1a','important');
        a.style.setProperty('visibility','visible','important');
        a.style.setProperty('opacity','1','important');
        a.style.setProperty('display','block','important');
      });
      // Force price visible
      var prices = info.querySelectorAll('.price-box .price');
      prices.forEach(function(p){
        p.style.setProperty('color','#1C3D35','important');
        p.style.setProperty('visibility','visible','important');
        p.style.setProperty('opacity','1','important');
      });
      // Force actions visible
      var actions = info.querySelector('.product-item-actions');
      if(actions){
        actions.style.setProperty('display','block','important');
        actions.style.setProperty('visibility','visible','important');
        actions.style.setProperty('opacity','1','important');
        actions.style.setProperty('position','static','important');
      }
      // Force Add to Cart button visible
      var btns = info.querySelectorAll('.action.tocart');
      btns.forEach(function(btn){
        btn.style.setProperty('display','block','important');
        btn.style.setProperty('visibility','visible','important');
        btn.style.setProperty('opacity','1','important');
        btn.style.setProperty('background','#1C3D35','important');
        btn.style.setProperty('color','#ffffff','important');
        btn.style.setProperty('width','100%','important');
      });
    });
  }

  // Run multiple times to catch Magento JS
  if(document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', function(){
      fixCards();
      setTimeout(fixCards, 300);
      setTimeout(fixCards, 800);
      setTimeout(fixCards, 1500);
    });
  } else {
    fixCards();
    setTimeout(fixCards, 300);
    setTimeout(fixCards, 800);
    setTimeout(fixCards, 1500);
  }
  window.addEventListener('load', function(){
    fixCards();
    setTimeout(fixCards, 500);
    setTimeout(fixCards, 1200);
  });

  // MutationObserver to catch dynamic changes
  var mo = new MutationObserver(function(){ fixCards(); });
  document.addEventListener('DOMContentLoaded', function(){
    var grid = document.querySelector('.products-grid, .product-items');
    if(grid) mo.observe(grid, { childList:true, subtree:true, attributes:true });
    else mo.observe(document.body, { childList:true, subtree:false });
  });
})();
</script>
ENDPATCH;

$newCss = $current . "\n" . $patch;
$stmt = $pdo->prepare("INSERT INTO core_config_data (scope,scope_id,path,value) VALUES('default',0,:p,:v) ON DUPLICATE KEY UPDATE value=VALUES(value)");
$stmt->execute([':p' => 'design/head/includes', ':v' => $newCss]);
echo "[OK] Definitive product card fix tersimpan\n";
passthru('php bin/magento cache:flush 2>&1');
echo "\n[✅] Selesai — Ctrl+Shift+R\n";
