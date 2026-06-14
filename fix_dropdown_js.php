<?php
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$row = $pdo->query("SELECT value FROM core_config_data WHERE path = 'design/head/includes'")->fetch(PDO::FETCH_ASSOC);
$currentCss = $row['value'] ?? '';

// Append targeted fix — CSS + JS combined
$patch = <<<'PATCH'
<style>
/* ── FORCE dropdown My Account text = BLACK ── */
/* 10 selector combinations untuk override apapun */
.panel.header .customer-welcome .customer-menu a,
.panel.header .customer-welcome ul a,
.panel.header li.customer-welcome ul li a,
.page-header .panel.wrapper .customer-menu li a,
.page-header .customer-welcome .customer-menu a,
.customer-welcome .customer-menu a,
.customer-welcome .customer-menu li a,
.header-links-wrapper .customer-menu li a,
.panel.header .links.customer-menu li a,
.sections .panel .customer-menu a {
  color: #000000 !important;
  background: transparent !important;
}
.panel.header .customer-welcome .customer-menu a:hover,
.customer-welcome .customer-menu li a:hover {
  color: #1C3D35 !important;
  background: #F0F0F0 !important;
}

/* Dropdown box styling */
.customer-welcome .customer-menu,
.panel.header .customer-welcome ul.customer-menu {
  background: #FFFFFF !important;
  border: 1px solid #DDD !important;
  border-radius: 8px !important;
  box-shadow: 0 6px 24px rgba(0,0,0,0.15) !important;
  padding: 6px 0 !important;
  min-width: 160px !important;
  z-index: 99999 !important;
}
</style>

<script>
(function(){
  // Fix dropdown text color via JS — bypass CSS inheritance completely
  function fixDropdownColors(){
    var menus = document.querySelectorAll('.customer-welcome .customer-menu, .customer-welcome ul');
    menus.forEach(function(menu){
      menu.style.setProperty('background','#ffffff','important');
      var links = menu.querySelectorAll('a, li, span');
      links.forEach(function(el){
        el.style.setProperty('color','#1a1a1a','important');
      });
    });
    // Re-attach hover
    var links = document.querySelectorAll('.customer-welcome .customer-menu a');
    links.forEach(function(a){
      a.style.setProperty('color','#1a1a1a','important');
      a.onmouseenter=function(){ this.style.setProperty('color','#1C3D35','important'); this.style.setProperty('background','#f5f5f5','important'); };
      a.onmouseleave=function(){ this.style.setProperty('color','#1a1a1a','important'); this.style.setProperty('background','transparent','important'); };
    });
  }

  // Run on load
  document.addEventListener('DOMContentLoaded', fixDropdownColors);
  window.addEventListener('load', fixDropdownColors);

  // Also watch for dropdown opening via MutationObserver
  var observer = new MutationObserver(function(mutations){
    mutations.forEach(function(m){
      if(m.target.classList && (
        m.target.classList.contains('customer-menu') ||
        m.target.classList.contains('customer-welcome')
      )){
        fixDropdownColors();
      }
    });
    fixDropdownColors();
  });

  document.addEventListener('DOMContentLoaded', function(){
    var welcomeEl = document.querySelector('.customer-welcome');
    if(welcomeEl){
      observer.observe(welcomeEl, { childList:true, subtree:true, attributes:true, attributeFilter:['style','class'] });
      // Also trigger on click
      welcomeEl.addEventListener('click', function(){
        setTimeout(fixDropdownColors, 50);
        setTimeout(fixDropdownColors, 200);
      });
    }
    fixDropdownColors();
  });
})();
</script>
PATCH;

$newCss = $currentCss . "\n" . $patch;

$stmt = $pdo->prepare("
    INSERT INTO core_config_data (scope, scope_id, path, value)
    VALUES ('default', 0, :path, :value)
    ON DUPLICATE KEY UPDATE value = VALUES(value)
");
$stmt->execute([':path' => 'design/head/includes', ':value' => $newCss]);
echo "[OK] JS+CSS fix dropdown tersimpan\n";

passthru('php bin/magento cache:flush 2>&1');
echo "\n[✅] Selesai — Ctrl+Shift+R\n";
