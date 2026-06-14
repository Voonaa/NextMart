<?php
/**
 * COMPLETE CSS RESET — Hapus semua CSS lama, tulis 1 file bersih
 */
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// ============================================================
//  SATU CSS BERSIH — tidak ada patch, tidak ada konflik
// ============================================================
$css = <<<'ENDCSS'
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root {
  --G  : #1C3D35;   /* hijau gelap */
  --GM : #2E5F52;   /* hijau mid */
  --AU : #C9954A;   /* emas */
  --W  : #FFFFFF;   /* putih */
  --CR : #F7F5F2;   /* krem */
  --BD : #E0DBD4;   /* border */
  --TK : #1A1A1A;   /* teks gelap */
  --TM : #555555;   /* teks mid */
}
*,*::before,*::after{box-sizing:border-box}

body{font-family:'Inter',sans-serif!important;background:var(--CR)!important;color:var(--TK)!important;-webkit-font-smoothing:antialiased!important}
.page-wrapper{background:var(--CR)!important}

/* ── TOP BAR (hijau gelap) ── */
.page-header .panel.wrapper{background:var(--G)!important}
.page-header .panel.header{max-width:1400px;margin:0 auto;padding:5px 36px;display:flex;justify-content:flex-end;align-items:center;gap:16px}

/* Top bar: semua teks PUTIH */
.panel.header .greet.welcome,
.panel.header .customer-welcome .action.switch,
.panel.header .customer-welcome .action.switch span,
.panel.header .header.links > li > a,
.panel.header .not-logged-in a{
  color:rgba(255,255,255,0.85)!important;
  font-size:.76rem!important;font-weight:500!important;text-decoration:none!important
}
.panel.header .header.links > li > a:hover{color:#fff!important}

/* ── DROPDOWN "My Account" ── BACKGROUND PUTIH + TEKS HITAM ── */
.panel.header .customer-welcome .customer-menu,
.customer-welcome .customer-menu{
  background:#fff!important;
  border:1px solid var(--BD)!important;
  border-radius:10px!important;
  box-shadow:0 8px 28px rgba(0,0,0,.15)!important;
  padding:6px 0!important;
  min-width:160px!important;
  z-index:9999!important;
  position:absolute!important;
}
/* SEMUA link di dalam dropdown = HITAM */
.customer-welcome .customer-menu li a,
.customer-welcome .customer-menu li a:link,
.customer-welcome .customer-menu li a:visited,
.customer-welcome ul li a,
.panel.header .customer-menu li a{
  color:#1A1A1A!important;          /* HITAM SOLID */
  background:transparent!important;
  font-size:.875rem!important;font-weight:500!important;
  padding:10px 20px!important;display:block!important;
  text-decoration:none!important;white-space:nowrap!important;
  transition:all .18s ease!important
}
.customer-welcome .customer-menu li a:hover,
.panel.header .customer-menu li a:hover{
  background:#F7F5F2!important;
  color:var(--G)!important;
}

/* ── MAIN HEADER (putih) ── */
.page-header{background:#fff!important;box-shadow:0 1px 0 var(--BD),0 2px 10px rgba(0,0,0,.06)!important;position:sticky!important;top:0!important;z-index:500!important}
.page-header .header.content{max-width:1400px;margin:0 auto;padding:0 36px;height:66px;display:flex;align-items:center;gap:20px;background:#fff!important}

/* Logo */
.logo{flex-shrink:0;margin:0}
.logo img{height:44px;width:auto;max-width:148px;object-fit:contain;display:block}

/* Search */
.block-search{flex:1;max-width:460px;margin:0;padding:0;position:relative}
.block-search .field.search{margin:0}
.block-search .control{border:none;padding:0;position:relative}
.block-search .input-text{height:40px;border:1.5px solid var(--BD)!important;border-radius:20px!important;padding:0 46px 0 18px!important;font-size:.875rem!important;font-family:'Inter',sans-serif!important;background:#F2F2F2!important;color:var(--TK)!important;width:100%!important;transition:all .2s ease!important;position:static!important}
.block-search .input-text:focus{outline:none!important;border-color:var(--G)!important;background:#fff!important;box-shadow:0 0 0 3px rgba(28,61,53,.1)!important}
.block-search .input-text::placeholder{color:#999!important}
.block-search .action.search{position:absolute!important;right:5px!important;top:4px!important;width:32px!important;height:32px!important;background:var(--G)!important;border:none!important;border-radius:50%!important;cursor:pointer!important;display:flex!important;align-items:center!important;justify-content:center!important;transition:all .2s ease!important}
.block-search .action.search:hover{background:var(--GM)!important}
.block-search .action.search::before{color:#fff!important;font-size:14px!important;line-height:1!important}

/* Cart */
.minicart-wrapper{flex-shrink:0}
.action.showcart{display:flex!important;align-items:center!important;justify-content:center!important;width:42px!important;height:42px!important;background:var(--G)!important;border-radius:50%!important;text-decoration:none!important;position:relative!important;transition:all .2s ease!important;cursor:pointer!important}
.action.showcart:hover{background:var(--GM)!important;transform:scale(1.05)!important}
.action.showcart::before{color:#fff!important;font-size:18px!important;line-height:1!important}
.action.showcart .counter.qty{position:absolute!important;top:-4px!important;right:-4px!important;background:var(--AU)!important;color:#fff!important;font-size:.6rem!important;font-weight:700!important;min-width:17px!important;height:17px!important;border-radius:9px!important;display:flex!important;align-items:center!important;justify-content:center!important;padding:0 4px!important;border:2px solid #fff!important;line-height:1!important}
.action.showcart .counter-label{display:none!important}

/* ── NAV BAR (putih + teks HIJAU) ── */
.nav-sections{background:#fff!important;border-top:1px solid var(--BD)!important;border-bottom:2px solid var(--G)!important;position:relative!important;z-index:490!important}
.nav-sections-item-content{padding:0!important}
.navigation{max-width:1400px;margin:0 auto;padding:0 36px}
.navigation ul{display:flex;list-style:none;margin:0;padding:0}
.navigation > ul > li{position:relative}

/* NAV TEKS = HIJAU GELAP */
.navigation > ul > li > a,
.navigation > ul > li > strong{
  color:var(--G)!important;        /* HIJAU GELAP — terbaca di bg putih */
  font-size:.82rem!important;font-weight:700!important;
  padding:14px 18px!important;display:flex!important;align-items:center!important;gap:5px!important;
  text-decoration:none!important;letter-spacing:.05em!important;text-transform:uppercase!important;
  border-bottom:3px solid transparent!important;transition:all .2s ease!important;cursor:pointer!important;white-space:nowrap!important
}
.navigation > ul > li > a:hover,
.navigation > ul > li.active > a,
.navigation > ul > li.has-active > a{
  color:var(--G)!important;border-bottom-color:var(--AU)!important;background:rgba(28,61,53,.05)!important
}

/* Submenu dropdown */
.navigation .submenu{display:none!important;position:absolute!important;top:100%!important;left:0!important;background:#fff!important;border:1px solid var(--BD)!important;border-top:3px solid var(--G)!important;border-radius:0 0 10px 10px!important;box-shadow:0 8px 28px rgba(0,0,0,.12)!important;min-width:200px!important;padding:8px 0!important;z-index:600!important;list-style:none!important;margin:0!important}
.navigation > ul > li:hover > .submenu,
.navigation > ul > li.opened > .submenu{display:block!important}
.navigation .submenu li{margin:0;padding:0;list-style:none}
.navigation .submenu li a{display:block!important;padding:10px 20px!important;color:var(--TK)!important;font-size:.875rem!important;font-weight:500!important;text-decoration:none!important;text-transform:none!important;letter-spacing:normal!important;border:none!important;background:none!important;transition:all .2s ease!important;white-space:nowrap!important}
.navigation .submenu li a:hover{background:var(--CR)!important;color:var(--G)!important;padding-left:26px!important}

/* ── PRODUCT GRID ── */
.products-grid .product-items{display:grid!important;grid-template-columns:repeat(auto-fill,minmax(210px,1fr))!important;gap:18px!important;margin:0!important;padding:0!important;list-style:none!important}
.products-grid .product-item{width:auto!important;margin:0!important;padding:0!important;display:flex!important;flex-direction:column!important}
.product-item-info{background:#fff!important;border:1px solid var(--BD)!important;border-radius:10px!important;overflow:hidden!important;display:flex!important;flex-direction:column!important;height:100%!important;transition:all .22s ease!important}
.product-item-info:hover{transform:translateY(-4px)!important;box-shadow:0 10px 30px rgba(0,0,0,.11)!important;border-color:rgba(28,61,53,.25)!important}
.product-item .product-image-wrapper{height:190px!important;overflow:hidden!important;padding-bottom:0!important}
.product-item .product-image-photo{width:100%!important;height:190px!important;object-fit:cover!important;display:block!important;transition:transform .3s ease!important}
.product-item-info:hover .product-image-photo{transform:scale(1.04)!important}
.product-item-details{padding:13px 14px 15px!important;display:flex!important;flex-direction:column!important;flex:1!important}
.product-item-name{margin-bottom:6px!important;flex:1!important}
.product-item-name a{color:var(--TK)!important;font-size:.88rem!important;font-weight:600!important;text-decoration:none!important;line-height:1.45!important;display:-webkit-box!important;-webkit-line-clamp:2!important;-webkit-box-orient:vertical!important;overflow:hidden!important}
.product-item-name a:hover{color:var(--G)!important}
.price-box{margin:7px 0 10px!important}
.price-box .price{color:var(--G)!important;font-size:1.05rem!important;font-weight:800!important}
.product-item-actions{margin-top:auto!important;display:block!important;overflow:visible!important}
.product-item-actions .actions-primary{display:block!important;width:100%!important}
.product-item-actions .action.tocart,.product-item-actions .tocart{display:block!important;width:100%!important;padding:10px 12px!important;background:var(--G)!important;color:#fff!important;border:none!important;border-radius:8px!important;font-size:.82rem!important;font-weight:700!important;font-family:'Inter',sans-serif!important;cursor:pointer!important;text-align:center!important;transition:all .2s ease!important;letter-spacing:.02em!important;text-transform:uppercase!important;visibility:visible!important;opacity:1!important}
.product-item-actions .action.tocart:hover{background:var(--GM)!important;transform:translateY(-1px)!important}

/* ── MODAL ── */
body._has-modal{overflow:hidden!important}
.modals-overlay{z-index:9000!important;background:rgba(0,0,0,.5)!important;position:fixed!important;inset:0!important}
.modal-popup,.modal-slide{z-index:9001!important}
.modal-popup .modal-inner-wrap{z-index:9001!important;background:#fff!important;border-radius:14px!important}
.modal-popup.confirm .modal-inner-wrap{z-index:9002!important;position:fixed!important;top:50%!important;left:50%!important;transform:translate(-50%,-50%)!important;width:90%!important;max-width:440px!important;box-shadow:0 20px 60px rgba(0,0,0,.25)!important}
.modal-popup .modal-header{padding:18px 22px!important;border-bottom:1px solid var(--BD)!important}
.modal-popup .modal-title{font-size:1rem!important;font-weight:700!important;color:var(--TK)!important}
.modal-popup .modal-content{padding:18px 22px!important;font-size:.9rem!important;color:var(--TM)!important}
.modal-popup .modal-footer{padding:14px 22px!important;border-top:1px solid var(--BD)!important;display:flex!important;gap:10px!important;justify-content:flex-end!important}

/* ── BUTTONS ── */
.action.primary,button.action.primary{background:var(--G)!important;border:none!important;color:#fff!important;border-radius:8px!important;padding:11px 22px!important;font-family:'Inter',sans-serif!important;font-weight:700!important;font-size:.875rem!important;cursor:pointer!important;transition:all .2s ease!important}
.action.primary:hover,button.action.primary:hover{background:var(--GM)!important}
.action.secondary,button.action.secondary{background:transparent!important;border:1.5px solid var(--BD)!important;color:var(--TK)!important;border-radius:8px!important;padding:10px 20px!important;font-family:'Inter',sans-serif!important;font-weight:600!important;cursor:pointer!important;transition:all .2s ease!important}
.action.secondary:hover{border-color:var(--G)!important;color:var(--G)!important}

/* ── MESSAGES ── */
.message.success{background:#e8f5e9!important;color:#2e7d32!important;border-left:4px solid #4caf50!important;border-radius:8px!important;padding:12px 16px!important;font-weight:500!important}
.message.error{background:#fdecea!important;color:#b71c1c!important;border-left:4px solid #ef5350!important;border-radius:8px!important;padding:12px 16px!important;font-weight:500!important}
.message.notice{background:#fff8e1!important;color:#e65100!important;border-left:4px solid #ffa726!important;border-radius:8px!important;padding:12px 16px!important;font-weight:500!important}

/* ── FORMS ── */
input[type="text"],input[type="email"],input[type="password"],input[type="tel"],input[type="number"],select,textarea{border:1.5px solid var(--BD)!important;border-radius:8px!important;padding:9px 13px!important;font-family:'Inter',sans-serif!important;font-size:.875rem!important;background:#fff!important;color:var(--TK)!important;transition:all .2s ease!important}
input:focus,select:focus,textarea:focus{outline:none!important;border-color:var(--G)!important;box-shadow:0 0 0 3px rgba(28,61,53,.09)!important}

/* ── LAYOUT ── */
.page-main{max-width:1400px;margin:0 auto;padding:0 36px!important}
.columns{padding-top:24px!important}

/* ── FOOTER ── */
.page-footer{background:var(--G)!important;color:rgba(255,255,255,.75)!important;margin-top:60px!important}
.footer.content{max-width:1400px;margin:0 auto;padding:40px 36px!important}
.footer.content a{color:rgba(255,255,255,.65)!important;text-decoration:none!important}
.footer.content a:hover{color:#fff!important}

/* ── BREADCRUMBS ── */
.breadcrumbs{padding:12px 0!important;background:transparent!important}
.breadcrumbs .item a{color:var(--G)!important;font-size:.8rem!important;text-decoration:none!important}

/* ── WHATSAPP ── */
.nx-whatsapp-float{position:fixed!important;bottom:24px!important;right:24px!important;width:52px!important;height:52px!important;background:#25D366!important;border-radius:50%!important;display:flex!important;align-items:center!important;justify-content:center!important;box-shadow:0 4px 18px rgba(37,211,102,.42)!important;z-index:8000!important;text-decoration:none!important;transition:all .2s ease!important}
.nx-whatsapp-float:hover{transform:scale(1.1)!important}
.nx-whatsapp-float svg{width:26px!important;height:26px!important;fill:#fff!important}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  .page-header .header.content{padding:0 16px!important;height:58px!important}
  .logo img{height:36px!important}
  .page-main{padding:0 16px!important}
  .products-grid .product-items{grid-template-columns:repeat(2,1fr)!important;gap:12px!important}
}
</style>

<script>
(function(){
  function init(){
    // Close dropdown on outside click
    document.addEventListener('click',function(e){
      document.querySelectorAll('.navigation > ul > li.level0').forEach(function(li){
        if(!li.contains(e.target)) li.classList.remove('opened');
      });
    },true);
    // Close on ESC
    document.addEventListener('keydown',function(e){
      if(e.key==='Escape') document.querySelectorAll('.navigation > ul > li.level0').forEach(function(li){li.classList.remove('opened');});
    });
    // WhatsApp button
    if(!document.querySelector('.nx-whatsapp-float')){
      var a=document.createElement('a');
      a.href='https://wa.me/6281234567890?text=Halo%20NexMart!';
      a.target='_blank';a.rel='noopener noreferrer';
      a.className='nx-whatsapp-float';a.setAttribute('aria-label','Chat WhatsApp');
      a.innerHTML='<svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
      document.body.appendChild(a);
    }
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',init);
  else init();
  window.addEventListener('load',init);
})();
</script>
ENDCSS;

// DELETE lama, INSERT baru — bersih total
$pdo->exec("DELETE FROM core_config_data WHERE path = 'design/head/includes' AND scope = 'default' AND scope_id = 0");
$pdo->exec("INSERT INTO core_config_data (scope, scope_id, path, value) VALUES ('default', 0, 'design/head/includes', " . $pdo->quote($css) . ")");

echo "[OK] CSS bersih FINAL tersimpan (" . strlen($css) . " bytes)\n";
echo "[OK] Semua CSS lama/konflik sudah dihapus\n\n";
passthru('php bin/magento cache:flush 2>&1');
echo "\n[✅] SELESAI — Ctrl+Shift+R\n";
