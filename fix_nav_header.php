<?php
/**
 * Fix Navigation Dropdown & Header Balance
 */
$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$customCss = <<<'ENDCSS'
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

/* ================================================================
   NEXMART PET SHOP — v7.0 Professional Fix
   ================================================================ */

:root {
  --nx-forest       : #1C3D35;
  --nx-forest-mid   : #234A3F;
  --nx-forest-light : #2E5F52;
  --nx-gold         : #C9954A;
  --nx-gold-dk      : #B07D35;
  --nx-gold-lt      : #D4A865;
  --nx-cream        : #FAF8F5;
  --nx-white        : #FFFFFF;
  --nx-border       : #E6E1D8;
  --nx-charcoal     : #2D2D2D;
  --nx-gray-mid     : #666666;
  --nx-gray-lt      : #9AA0A6;
  --nx-radius       : 12px;
  --nx-radius-sm    : 8px;
  --nx-radius-pill  : 50px;
  --nx-shadow-sm    : 0 4px 16px rgba(0,0,0,0.08);
  --nx-shadow-md    : 0 8px 32px rgba(0,0,0,0.12);
  --nx-transition   : all 0.25s ease;
}

/* ── GLOBAL ─────────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; }
body {
  font-family: 'Inter', sans-serif !important;
  color: var(--nx-charcoal) !important;
  background: var(--nx-cream) !important;
  -webkit-font-smoothing: antialiased !important;
}
.page-wrapper { background: var(--nx-cream) !important; }

/* ── TOP BAR ────────────────────────────────────────────────── */
.page-header .panel.wrapper {
  background: var(--nx-forest) !important;
  border-bottom: none !important;
}
.page-header .panel.header {
  display: flex !important;
  justify-content: flex-end !important;
  align-items: center !important;
  padding: 6px 40px !important;
  max-width: 1400px !important;
  margin: 0 auto !important;
}
.panel.header .header.links,
.panel.header .header.links li { margin: 0 !important; padding: 0 !important; list-style: none !important; display: flex !important; align-items: center !important; gap: 16px !important; }
.panel.header .header.links > li > a,
.panel.header .greet.welcome {
  color: rgba(255,255,255,0.8) !important;
  font-size: 0.78rem !important;
  font-weight: 500 !important;
  text-decoration: none !important;
  transition: var(--nx-transition) !important;
}
.panel.header .header.links > li > a:hover { color: var(--nx-gold-lt) !important; }

/* ── STICKY HEADER ──────────────────────────────────────────── */
.page-header {
  background: var(--nx-white) !important;
  border-bottom: none !important;
  box-shadow: 0 2px 12px rgba(0,0,0,0.08) !important;
  position: sticky !important;
  top: 0 !important;
  z-index: 500 !important;
  width: 100% !important;
}
.page-header .header.content {
  padding: 0 40px !important;
  display: flex !important;
  align-items: center !important;
  gap: 24px !important;
  height: 68px !important;
  max-width: 1400px !important;
  margin: 0 auto !important;
  background: var(--nx-white) !important;
}

/* ── LOGO ───────────────────────────────────────────────────── */
.logo { flex-shrink: 0 !important; margin: 0 !important; line-height: 1 !important; }
.logo img {
  height: 46px !important;
  width: auto !important;
  max-width: 150px !important;
  object-fit: contain !important;
  display: block !important;
}

/* ── SEARCH BAR ─────────────────────────────────────────────── */
.block-search {
  flex: 1 !important;
  max-width: 480px !important;
  margin: 0 !important;
  padding: 0 !important;
  position: relative !important;
}
.block-search .field.search { margin: 0 !important; }
.block-search .control { border: none !important; padding: 0 !important; position: relative !important; }
.block-search .input-text {
  height: 42px !important;
  border: 1.5px solid var(--nx-border) !important;
  border-radius: var(--nx-radius-pill) !important;
  padding: 0 48px 0 20px !important;
  font-size: 0.875rem !important;
  font-family: 'Inter', sans-serif !important;
  background: #F5F5F5 !important;
  color: var(--nx-charcoal) !important;
  transition: var(--nx-transition) !important;
  width: 100% !important;
  position: static !important;
}
.block-search .input-text:focus {
  outline: none !important;
  border-color: var(--nx-forest) !important;
  background: var(--nx-white) !important;
  box-shadow: 0 0 0 3px rgba(28,61,53,0.08) !important;
}
.block-search .action.search {
  height: 32px !important; width: 32px !important;
  background: var(--nx-forest) !important;
  border: none !important; border-radius: 50% !important;
  color: var(--nx-white) !important; cursor: pointer !important;
  position: absolute !important; right: 6px !important; top: 5px !important;
  display: flex !important; align-items: center !important; justify-content: center !important;
  transition: var(--nx-transition) !important;
}
.block-search .action.search:hover { background: var(--nx-forest-light) !important; }
.block-search .action.search:before { font-size: 15px !important; color: white !important; line-height: 1 !important; }

/* ── HEADER RIGHT ICONS ─────────────────────────────────────── */
.header.content .minicart-wrapper,
.header.content .authorization-link,
.header.content .customer-welcome {
  flex-shrink: 0 !important;
}

/* Cart icon - clean & compact */
.action.showcart {
  position: relative !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 42px !important;
  height: 42px !important;
  background: var(--nx-forest) !important;
  border-radius: 50% !important;
  transition: var(--nx-transition) !important;
  text-decoration: none !important;
  cursor: pointer !important;
}
.action.showcart:hover { background: var(--nx-forest-light) !important; transform: scale(1.05) !important; }
.action.showcart:before {
  color: var(--nx-white) !important;
  font-size: 19px !important;
  line-height: 1 !important;
}
/* Cart badge */
.action.showcart .counter.qty {
  background: var(--nx-gold) !important;
  color: var(--nx-white) !important;
  font-size: 0.6rem !important;
  font-weight: 700 !important;
  min-width: 16px !important;
  height: 16px !important;
  border-radius: 8px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  position: absolute !important;
  top: -3px !important; right: -3px !important;
  padding: 0 4px !important;
  border: 2px solid var(--nx-white) !important;
}
.action.showcart .counter-label { display: none !important; }
.action.showcart .counter-number { line-height: 1 !important; }

/* ── NAVIGATION BAR ─────────────────────────────────────────── */
.nav-sections {
  background: var(--nx-forest) !important;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15) !important;
  position: relative !important;
  z-index: 490 !important;
}
.nav-sections-item-content { padding: 0 !important; }
.navigation {
  max-width: 1400px !important;
  margin: 0 auto !important;
  padding: 0 40px !important;
  position: relative !important;
}
.navigation ul {
  display: flex !important;
  list-style: none !important;
  margin: 0 !important; padding: 0 !important;
  gap: 0 !important;
}

/* TOP LEVEL NAV ITEMS */
.navigation > ul > li { position: relative !important; }
.navigation > ul > li > a,
.navigation > ul > li > strong {
  color: rgba(255,255,255,0.92) !important;
  font-size: 0.82rem !important;
  font-weight: 600 !important;
  padding: 14px 18px !important;
  display: flex !important;
  align-items: center !important;
  gap: 6px !important;
  text-decoration: none !important;
  letter-spacing: 0.04em !important;
  text-transform: uppercase !important;
  transition: var(--nx-transition) !important;
  border-bottom: 3px solid transparent !important;
  white-space: nowrap !important;
  cursor: pointer !important;
}
.navigation > ul > li > a:hover,
.navigation > ul > li.active > a,
.navigation > ul > li.has-active > a,
.navigation > ul > li.opened > a {
  color: var(--nx-white) !important;
  border-bottom-color: var(--nx-gold) !important;
  background: rgba(255,255,255,0.06) !important;
}

/* ── DROPDOWN SUBMENU ───────────────────────────────────────── */
.navigation .submenu {
  background: var(--nx-white) !important;
  border: 1px solid var(--nx-border) !important;
  border-top: 3px solid var(--nx-forest) !important;
  border-radius: 0 0 var(--nx-radius) var(--nx-radius) !important;
  box-shadow: var(--nx-shadow-md) !important;
  min-width: 200px !important;
  position: absolute !important;
  top: 100% !important;
  left: 0 !important;
  z-index: 999 !important;
  display: none !important;
  padding: 8px 0 !important;
  list-style: none !important;
  margin: 0 !important;
}
/* Show on hover OR opened class */
.navigation > ul > li:hover > .submenu,
.navigation > ul > li.opened > .submenu {
  display: block !important;
}

/* SUBMENU ITEMS - OVERRIDE semua warna */
.navigation .submenu li { margin: 0 !important; padding: 0 !important; list-style: none !important; }
.navigation .submenu li > a {
  color: var(--nx-charcoal) !important;
  font-size: 0.875rem !important;
  font-weight: 500 !important;
  padding: 10px 20px !important;
  display: block !important;
  text-decoration: none !important;
  transition: var(--nx-transition) !important;
  border: none !important;
  background: none !important;
  white-space: nowrap !important;
  letter-spacing: normal !important;
  text-transform: none !important;
  line-height: 1.4 !important;
}
.navigation .submenu li > a:hover {
  background: var(--nx-cream) !important;
  color: var(--nx-forest) !important;
  padding-left: 24px !important;
}
.navigation .submenu li.active > a {
  color: var(--nx-forest) !important;
  font-weight: 600 !important;
  background: rgba(28,61,53,0.06) !important;
}
/* Override any gold/yellow on submenu - no colored text in submenu */
.navigation .submenu li > a,
.navigation .submenu li > a:link,
.navigation .submenu li > a:visited {
  color: var(--nx-charcoal) !important;
}

/* ── MEGA MENU FIX (multiple columns) ──────────────────────── */
.navigation > ul > li.level0.has-children > .submenu.level0 {
  min-width: 600px !important;
  display: none !important;
  padding: 16px 0 !important;
  columns: 3 !important;
  column-gap: 0 !important;
}
.navigation > ul > li.level0.has-children:hover > .submenu.level0,
.navigation > ul > li.level0.has-children.opened > .submenu.level0 {
  display: block !important;
}

/* ── FIX: MODAL / POPUP Z-INDEX ─────────────────────────────── */
body._has-modal { overflow: hidden !important; }
.modals-overlay {
  z-index: 9000 !important;
  background: rgba(0,0,0,0.5) !important;
  position: fixed !important;
  top: 0 !important; left: 0 !important;
  width: 100% !important; height: 100% !important;
}
.modal-popup, .modal-slide { z-index: 9001 !important; }
.modal-popup._inner-scroll .modal-inner-wrap { z-index: 9001 !important; }
.modal-popup.confirm .modal-inner-wrap {
  z-index: 9002 !important;
  position: fixed !important;
  top: 50% !important; left: 50% !important;
  transform: translate(-50%, -50%) !important;
  max-width: 460px !important;
  width: 90% !important;
  border-radius: 16px !important;
  box-shadow: 0 20px 60px rgba(0,0,0,0.3) !important;
  background: var(--nx-white) !important;
}
.modal-popup .modal-header { border-bottom: 1px solid var(--nx-border) !important; padding: 20px 24px !important; }
.modal-popup .modal-title { font-size: 1.1rem !important; font-weight: 700 !important; color: var(--nx-charcoal) !important; }
.modal-popup .modal-content { padding: 20px 24px !important; font-size: 0.95rem !important; color: var(--nx-gray-mid) !important; }
.modal-popup .modal-footer { padding: 16px 24px !important; border-top: 1px solid var(--nx-border) !important; display: flex !important; gap: 10px !important; justify-content: flex-end !important; }

/* ── PRODUCT CARDS ──────────────────────────────────────────── */
.product-items { display: flex !important; flex-wrap: wrap !important; margin: 0 -10px !important; }
.product-item {
  padding: 10px !important;
  border-radius: var(--nx-radius) !important;
  overflow: hidden !important;
  transition: var(--nx-transition) !important;
}
.product-item-info {
  background: var(--nx-white) !important;
  border: 1px solid var(--nx-border) !important;
  border-radius: var(--nx-radius) !important;
  overflow: hidden !important;
  transition: var(--nx-transition) !important;
  height: 100% !important;
}
.product-item-info:hover {
  transform: translateY(-4px) !important;
  box-shadow: var(--nx-shadow-md) !important;
  border-color: rgba(28,61,53,0.3) !important;
}
.product-item-details { padding: 14px 16px 16px !important; }
.product-item-name a {
  color: var(--nx-charcoal) !important;
  font-size: 0.9rem !important;
  font-weight: 600 !important;
  text-decoration: none !important;
  line-height: 1.4 !important;
  display: block !important;
  margin-bottom: 8px !important;
}
.product-item-name a:hover { color: var(--nx-forest) !important; }
.price-box .price {
  color: var(--nx-forest) !important;
  font-size: 1.05rem !important;
  font-weight: 800 !important;
}
.product-item .action.tocart,
.product-item .action.primary {
  background: var(--nx-forest) !important;
  color: var(--nx-white) !important;
  border: none !important;
  border-radius: var(--nx-radius-sm) !important;
  padding: 9px 14px !important;
  font-size: 0.82rem !important;
  font-weight: 600 !important;
  cursor: pointer !important;
  width: 100% !important;
  margin-top: 10px !important;
  transition: var(--nx-transition) !important;
  text-align: center !important;
  display: block !important;
}
.product-item .action.tocart:hover,
.product-item .action.primary:hover {
  background: var(--nx-forest-light) !important;
  transform: translateY(-1px) !important;
}

/* ── BUTTONS GLOBAL ─────────────────────────────────────────── */
.action.primary, button.action.primary, .btn-primary {
  background: var(--nx-forest) !important;
  border: 2px solid var(--nx-forest) !important;
  color: var(--nx-white) !important;
  border-radius: var(--nx-radius-sm) !important;
  padding: 12px 24px !important;
  font-family: 'Inter', sans-serif !important;
  font-weight: 600 !important;
  font-size: 0.9rem !important;
  cursor: pointer !important;
  transition: var(--nx-transition) !important;
}
.action.primary:hover, button.action.primary:hover {
  background: var(--nx-forest-light) !important;
  border-color: var(--nx-forest-light) !important;
}
.action.secondary, button.action.secondary {
  background: transparent !important;
  border: 1.5px solid var(--nx-border) !important;
  color: var(--nx-charcoal) !important;
  border-radius: var(--nx-radius-sm) !important;
  padding: 11px 22px !important;
  font-family: 'Inter', sans-serif !important;
  font-weight: 600 !important;
  cursor: pointer !important;
  transition: var(--nx-transition) !important;
}
.action.secondary:hover { border-color: var(--nx-forest) !important; color: var(--nx-forest) !important; }

/* ── MESSAGES ───────────────────────────────────────────────── */
.message.success { background: #e8f5e9 !important; color: #2e7d32 !important; border-left: 4px solid #4caf50 !important; border-radius: var(--nx-radius-sm) !important; padding: 12px 16px !important; font-weight: 500 !important; }
.message.error   { background: #fdecea !important; color: #c62828 !important; border-left: 4px solid #ef5350 !important; border-radius: var(--nx-radius-sm) !important; padding: 12px 16px !important; font-weight: 500 !important; }
.message.notice  { background: #fff8e1 !important; color: #f57f17 !important; border-left: 4px solid #ffc107 !important; border-radius: var(--nx-radius-sm) !important; padding: 12px 16px !important; font-weight: 500 !important; }

/* ── BREADCRUMBS ────────────────────────────────────────────── */
.breadcrumbs { background: transparent !important; padding: 12px 0 !important; }
.breadcrumbs .item a { color: var(--nx-forest) !important; font-size: 0.82rem !important; text-decoration: none !important; }
.breadcrumbs .item a:hover { color: var(--nx-gold-dk) !important; }
.breadcrumbs .item:not(:last-child)::after { color: var(--nx-gray-lt) !important; }

/* ── PAGE LAYOUT ────────────────────────────────────────────── */
.page-main { max-width: 1400px !important; margin: 0 auto !important; padding: 0 40px !important; }
.columns { padding-top: 20px !important; }

/* ── FORMS ──────────────────────────────────────────────────── */
input[type="text"], input[type="email"], input[type="password"],
input[type="tel"], input[type="number"], select, textarea {
  border: 1.5px solid var(--nx-border) !important;
  border-radius: var(--nx-radius-sm) !important;
  padding: 10px 14px !important;
  font-family: 'Inter', sans-serif !important;
  font-size: 0.9rem !important;
  transition: var(--nx-transition) !important;
  background: var(--nx-white) !important;
  color: var(--nx-charcoal) !important;
}
input:focus, select:focus, textarea:focus {
  outline: none !important;
  border-color: var(--nx-forest) !important;
  box-shadow: 0 0 0 3px rgba(28,61,53,0.08) !important;
}

/* ── FOOTER ─────────────────────────────────────────────────── */
.page-footer { background: var(--nx-forest) !important; color: rgba(255,255,255,0.8) !important; margin-top: 60px !important; }
.footer.content { max-width: 1400px !important; margin: 0 auto !important; padding: 40px !important; }
.footer.content a { color: rgba(255,255,255,0.7) !important; text-decoration: none !important; transition: var(--nx-transition) !important; }
.footer.content a:hover { color: var(--nx-gold-lt) !important; }

/* ── WHATSAPP FLOAT ─────────────────────────────────────────── */
.nx-whatsapp-float {
  position: fixed !important;
  bottom: 24px !important; right: 24px !important;
  width: 54px !important; height: 54px !important;
  background: #25D366 !important;
  border-radius: 50% !important;
  display: flex !important; align-items: center !important; justify-content: center !important;
  box-shadow: 0 4px 20px rgba(37,211,102,0.4) !important;
  z-index: 8000 !important;
  transition: var(--nx-transition) !important;
  text-decoration: none !important;
}
.nx-whatsapp-float:hover { transform: scale(1.1) !important; box-shadow: 0 8px 32px rgba(37,211,102,0.55) !important; }
.nx-whatsapp-float svg { width: 26px !important; height: 26px !important; fill: white !important; }

/* ── MOBILE ─────────────────────────────────────────────────── */
@media (max-width: 768px) {
  .page-header .header.content { padding: 0 16px !important; height: 58px !important; }
  .logo img { height: 38px !important; }
  .page-main { padding: 0 16px !important; }
  .page-header .panel.header { padding: 5px 16px !important; }
}
</style>

<script>
(function() {
  'use strict';

  function initNavFix() {
    // ── 1. CLOSE DROPDOWN WHEN CLICKING OUTSIDE ──────────────────
    document.addEventListener('click', function(e) {
      var navItems = document.querySelectorAll('.navigation > ul > li.level0');
      navItems.forEach(function(item) {
        if (!item.contains(e.target)) {
          item.classList.remove('opened');
        }
      });
    }, true);

    // ── 2. TOGGLE DROPDOWN ON CLICK (mobile & desktop backup) ────
    var navItems = document.querySelectorAll('.navigation > ul > li.level0.has-children');
    navItems.forEach(function(item) {
      var link = item.querySelector('a, strong');
      if (link) {
        link.addEventListener('click', function(e) {
          var isDesktop = window.innerWidth >= 768;
          if (isDesktop) {
            // On desktop: hover handles it, click just follows the link
            return true;
          }
          // On mobile: toggle
          e.preventDefault();
          var wasOpen = item.classList.contains('opened');
          navItems.forEach(function(i) { i.classList.remove('opened'); });
          if (!wasOpen) item.classList.add('opened');
        });
      }
    });

    // ── 3. CLOSE ON ESC KEY ───────────────────────────────────────
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        document.querySelectorAll('.navigation > ul > li.level0').forEach(function(i) {
          i.classList.remove('opened');
        });
      }
    });

    // ── 4. WHATSAPP FLOAT BUTTON ──────────────────────────────────
    if (!document.querySelector('.nx-whatsapp-float')) {
      var btn = document.createElement('a');
      btn.href = 'https://wa.me/6281234567890?text=Halo%20NexMart%2C%20saya%20ingin%20bertanya%20tentang%20produk';
      btn.target = '_blank';
      btn.rel = 'noopener noreferrer';
      btn.className = 'nx-whatsapp-float';
      btn.setAttribute('aria-label', 'Chat WhatsApp');
      btn.innerHTML = '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
      document.body.appendChild(btn);
    }
  }

  // Run after DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initNavFix);
  } else {
    initNavFix();
  }
  // Also run after Magento JS loads (it uses require.js)
  window.addEventListener('load', initNavFix);
})();
</script>
ENDCSS;

echo "=== Menyimpan CSS & JS fix v7.0 ===\n";
$stmt = $pdo->prepare("
    INSERT INTO core_config_data (scope, scope_id, path, value)
    VALUES ('default', 0, :path, :value)
    ON DUPLICATE KEY UPDATE value = VALUES(value)
");
$stmt->execute([':path' => 'design/head/includes', ':value' => $customCss]);
echo "  [OK] CSS + JS tersimpan (" . strlen($customCss) . " bytes)\n";

echo "\n=== Flushing cache ===\n";
passthru('php bin/magento cache:flush 2>&1');
echo "\n=== ✅ SELESAI ===\n";
echo "Perubahan:\n";
echo "  1. ✅ Dropdown nav MENUTUP saat klik di luar (click-outside + ESC)\n";
echo "  2. ✅ Warna teks submenu SERAGAM (hitam/charcoal, bukan kuning)\n";
echo "  3. ✅ Cart icon ukuran proporsional (42px)\n";
echo "  4. ✅ Header height 68px (compact & professional)\n";
echo "  5. ✅ Top bar forest green dengan link putih\n";
echo "  6. ✅ Hover-to-open submenu di desktop, click-to-toggle di mobile\n";
