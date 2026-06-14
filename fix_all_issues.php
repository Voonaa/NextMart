<?php
/**
 * Fix All Issues Script:
 * 1. Modal/popup z-index fix (hapus item keranjang muncul di belakang)
 * 2. Header lebih compact & sticky yang benar
 * 3. Aktifkan Flat Rate dengan benar untuk checkout testing
 * 4. Perbaikan tampilan keseluruhan
 */

$env = include __DIR__ . '/app/etc/env.php';
$db  = $env['db']['connection']['default'];
$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']};charset=utf8mb4", $db['username'], $db['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// =====================================================================
// CUSTOM CSS - Full Premium Redesign with All Fixes
// =====================================================================
$customCss = <<<'ENDCSS'
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

/* ================================================================
   NEXMART PET SHOP — v6.0 Professional Fix
   Fix: Modal z-index, Header compact, Sticky header proper
   ================================================================ */

:root {
  --nx-forest       : #1C3D35;
  --nx-forest-mid   : #234A3F;
  --nx-forest-light : #2E5F52;
  --nx-gold         : #C9954A;
  --nx-gold-dk      : #B07D35;
  --nx-gold-lt      : #D4A865;
  --nx-gold-pale    : rgba(201,149,74,0.08);
  --nx-cream        : #FAF8F5;
  --nx-white        : #FFFFFF;
  --nx-border       : #E6E1D8;
  --nx-charcoal     : #2D2D2D;
  --nx-gray-mid     : #666666;
  --nx-gray-lt      : #999999;
  --nx-radius       : 12px;
  --nx-radius-sm    : 8px;
  --nx-radius-pill  : 50px;
  --nx-shadow-xs    : 0 2px 8px rgba(28,61,53,0.05);
  --nx-shadow-sm    : 0 4px 16px rgba(28,61,53,0.07);
  --nx-shadow-md    : 0 10px 32px rgba(28,61,53,0.11);
  --nx-transition   : all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ── GLOBAL ─────────────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; }
body {
  font-family: 'Inter', sans-serif !important;
  color: var(--nx-charcoal) !important;
  background: var(--nx-cream) !important;
  -webkit-font-smoothing: antialiased !important;
}
.page-wrapper { background: var(--nx-cream) !important; }

/* ── FIX: MODAL & POPUP Z-INDEX (CRITICAL) ───────────────────────── */
/* Pastikan overlay modal selalu di atas segalanya */
body._has-modal { overflow: hidden !important; }

.modals-overlay {
  z-index: 10000 !important;
  background: rgba(0,0,0,0.55) !important;
  position: fixed !important;
  top: 0 !important; left: 0 !important;
  width: 100% !important; height: 100% !important;
}
.modal-popup,
.modal-slide,
.modal-inner-wrap {
  z-index: 10001 !important;
  position: relative !important;
}
.modal-popup._inner-scroll .modal-inner-wrap {
  z-index: 10001 !important;
}
/* Fix khusus untuk confirmation popup (hapus item keranjang) */
.modal-popup.confirm {
  z-index: 10002 !important;
}
.modal-popup.confirm .modal-inner-wrap {
  z-index: 10002 !important;
  position: fixed !important;
  top: 50% !important;
  left: 50% !important;
  transform: translate(-50%, -50%) !important;
  max-width: 460px !important;
  width: 90% !important;
  border-radius: 16px !important;
  box-shadow: 0 20px 60px rgba(0,0,0,0.25) !important;
  background: var(--nx-white) !important;
}
.modal-popup .modal-header {
  border-bottom: 1px solid var(--nx-border) !important;
  padding: 20px 24px !important;
}
.modal-popup .modal-title {
  font-size: 1.1rem !important;
  font-weight: 700 !important;
  color: var(--nx-charcoal) !important;
}
.modal-popup .modal-content {
  padding: 20px 24px !important;
  font-size: 0.95rem !important;
  color: var(--nx-gray-mid) !important;
}
.modal-popup .modal-footer {
  padding: 16px 24px !important;
  border-top: 1px solid var(--nx-border) !important;
  display: flex !important;
  gap: 10px !important;
  justify-content: flex-end !important;
}

/* ── PANEL TOP BAR (HIDE) ────────────────────────────────────────── */
.page-header .panel.wrapper {
  background: var(--nx-cream) !important;
  border-bottom: 1px solid var(--nx-border) !important;
}
.page-header .panel.header {
  display: flex !important;
  justify-content: flex-end !important;
  padding: 4px 32px !important;
  max-width: 1400px !important;
  margin: 0 auto !important;
}
.panel.header .header.links > li > a,
.panel.header .greet.welcome {
  color: var(--nx-gray-lt) !important;
  font-size: 0.75rem !important;
  font-weight: 500 !important;
  text-decoration: none !important;
  transition: var(--nx-transition) !important;
}
.panel.header .header.links > li > a:hover { color: var(--nx-gold-dk) !important; }

/* ── STICKY HEADER (COMPACT & PROFESSIONAL) ──────────────────────── */
.page-header {
  background: var(--nx-white) !important;
  border-bottom: 2px solid var(--nx-forest) !important;
  box-shadow: 0 2px 16px rgba(28,61,53,0.1) !important;
  position: sticky !important;
  top: 0 !important;
  z-index: 9000 !important;
  width: 100% !important;
  transition: box-shadow 0.3s ease !important;
}
.page-header .header.content {
  padding: 10px 32px !important;
  display: flex !important;
  align-items: center !important;
  gap: 16px !important;
  min-height: 64px !important;
  max-width: 1400px !important;
  margin: 0 auto !important;
  background: var(--nx-white) !important;
}

/* ── LOGO (COMPACT) ─────────────────────────────────────────────── */
.logo {
  flex-shrink: 0 !important;
  margin: 0 !important;
}
.logo img {
  height: 44px !important;
  width: auto !important;
  max-width: 160px !important;
  object-fit: contain !important;
  display: block !important;
}

/* ── SEARCH BAR (CENTER) ─────────────────────────────────────────── */
.block-search {
  flex: 1 !important;
  max-width: 500px !important;
  margin: 0 auto !important;
}
.block-search .field.search { margin: 0 !important; }
.block-search .control {
  border: none !important;
  background: transparent !important;
}
.block-search .input-text {
  height: 40px !important;
  border: 2px solid var(--nx-border) !important;
  border-radius: var(--nx-radius-pill) !important;
  padding: 0 44px 0 18px !important;
  font-size: 0.875rem !important;
  font-family: 'Inter', sans-serif !important;
  background: var(--nx-cream) !important;
  color: var(--nx-charcoal) !important;
  transition: var(--nx-transition) !important;
  width: 100% !important;
}
.block-search .input-text::placeholder { color: var(--nx-gray-lt) !important; }
.block-search .input-text:focus {
  outline: none !important;
  border-color: var(--nx-forest) !important;
  background: var(--nx-white) !important;
  box-shadow: 0 0 0 3px rgba(28,61,53,0.1) !important;
}
.block-search .action.search {
  height: 40px !important;
  width: 40px !important;
  background: var(--nx-forest) !important;
  border: none !important;
  border-radius: 50% !important;
  color: var(--nx-white) !important;
  cursor: pointer !important;
  position: absolute !important;
  right: 0 !important;
  top: 0 !important;
}
.block-search .action.search:before {
  font-size: 18px !important;
  color: white !important;
  line-height: 40px !important;
}

/* ── HEADER ICONS (CART, ACCOUNT) ───────────────────────────────── */
.minicart-wrapper,
.authorization-link,
.customer-welcome {
  flex-shrink: 0 !important;
}
.action.showcart {
  position: relative !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 44px !important;
  height: 44px !important;
  background: var(--nx-forest) !important;
  border-radius: 50% !important;
  transition: var(--nx-transition) !important;
  text-decoration: none !important;
}
.action.showcart:hover {
  background: var(--nx-forest-light) !important;
  transform: scale(1.05) !important;
}
.action.showcart:before {
  color: var(--nx-white) !important;
  font-size: 20px !important;
  line-height: 1 !important;
}
.action.showcart .counter.qty {
  background: var(--nx-gold) !important;
  color: var(--nx-white) !important;
  font-size: 0.65rem !important;
  font-weight: 700 !important;
  min-width: 18px !important;
  height: 18px !important;
  border-radius: 9px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  position: absolute !important;
  top: -2px !important;
  right: -2px !important;
  padding: 0 4px !important;
}

/* ── NAVIGATION BAR ──────────────────────────────────────────────── */
.nav-sections {
  background: var(--nx-forest) !important;
  box-shadow: 0 2px 8px rgba(28,61,53,0.2) !important;
}
.nav-sections .section-item-content { padding: 0 !important; }
.navigation { max-width: 1400px !important; margin: 0 auto !important; padding: 0 32px !important; }
.navigation ul { display: flex !important; list-style: none !important; margin: 0 !important; padding: 0 !important; }
.navigation > ul > li > a,
.navigation > ul > li > strong {
  color: rgba(255,255,255,0.9) !important;
  font-size: 0.875rem !important;
  font-weight: 600 !important;
  padding: 13px 16px !important;
  display: block !important;
  text-decoration: none !important;
  letter-spacing: 0.02em !important;
  text-transform: uppercase !important;
  transition: var(--nx-transition) !important;
  border-bottom: 3px solid transparent !important;
}
.navigation > ul > li > a:hover,
.navigation > ul > li.active > a,
.navigation > ul > li.has-active > a {
  color: var(--nx-gold-lt) !important;
  border-bottom-color: var(--nx-gold) !important;
}
/* Dropdown */
.navigation .submenu {
  background: var(--nx-white) !important;
  border: 1px solid var(--nx-border) !important;
  border-top: 3px solid var(--nx-forest) !important;
  border-radius: 0 0 var(--nx-radius) var(--nx-radius) !important;
  box-shadow: var(--nx-shadow-md) !important;
  min-width: 200px !important;
}
.navigation .submenu li > a {
  color: var(--nx-charcoal) !important;
  font-size: 0.875rem !important;
  padding: 10px 20px !important;
  transition: var(--nx-transition) !important;
}
.navigation .submenu li > a:hover {
  background: var(--nx-cream) !important;
  color: var(--nx-forest) !important;
}

/* ── PAGE MAIN CONTENT ───────────────────────────────────────────── */
.page-main { max-width: 1400px !important; margin: 0 auto !important; padding: 0 32px !important; }
.columns { padding-top: 24px !important; }

/* ── PRODUCT CARDS ───────────────────────────────────────────────── */
.product-item {
  border-radius: var(--nx-radius) !important;
  overflow: hidden !important;
  transition: var(--nx-transition) !important;
  background: var(--nx-white) !important;
  border: 1px solid var(--nx-border) !important;
}
.product-item:hover {
  transform: translateY(-4px) !important;
  box-shadow: var(--nx-shadow-md) !important;
  border-color: var(--nx-gold) !important;
}
.product-item .product-item-info { padding: 0 !important; }
.product-item .product-image-wrapper { border-radius: 0 !important; }
.product-item-details { padding: 14px 16px !important; }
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
  font-size: 1.1rem !important;
  font-weight: 800 !important;
}
.product-item .action.primary,
.product-item .tocart {
  background: var(--nx-forest) !important;
  color: var(--nx-white) !important;
  border: none !important;
  border-radius: var(--nx-radius-sm) !important;
  padding: 9px 16px !important;
  font-size: 0.82rem !important;
  font-weight: 600 !important;
  cursor: pointer !important;
  width: 100% !important;
  margin-top: 10px !important;
  transition: var(--nx-transition) !important;
  letter-spacing: 0.03em !important;
}
.product-item .action.primary:hover,
.product-item .tocart:hover {
  background: var(--nx-forest-light) !important;
  transform: translateY(-1px) !important;
  box-shadow: var(--nx-shadow-sm) !important;
}

/* ── BUTTONS (GLOBAL) ────────────────────────────────────────────── */
.action.primary, button.action.primary {
  background: var(--nx-forest) !important;
  border: 2px solid var(--nx-forest) !important;
  color: var(--nx-white) !important;
  border-radius: var(--nx-radius-sm) !important;
  padding: 12px 24px !important;
  font-family: 'Inter', sans-serif !important;
  font-weight: 600 !important;
  font-size: 0.9rem !important;
  letter-spacing: 0.03em !important;
  cursor: pointer !important;
  transition: var(--nx-transition) !important;
}
.action.primary:hover, button.action.primary:hover {
  background: var(--nx-forest-light) !important;
  border-color: var(--nx-forest-light) !important;
  transform: translateY(-1px) !important;
}
.action.secondary, button.action.secondary {
  background: transparent !important;
  border: 2px solid var(--nx-border) !important;
  color: var(--nx-charcoal) !important;
  border-radius: var(--nx-radius-sm) !important;
  padding: 11px 22px !important;
  font-family: 'Inter', sans-serif !important;
  font-weight: 600 !important;
  cursor: pointer !important;
  transition: var(--nx-transition) !important;
}
.action.secondary:hover { border-color: var(--nx-forest) !important; color: var(--nx-forest) !important; }

/* ── CART PAGE ───────────────────────────────────────────────────── */
.cart.table-wrapper { border-radius: var(--nx-radius) !important; overflow: hidden !important; }
.cart thead > tr > th { background: var(--nx-forest) !important; color: var(--nx-white) !important; font-weight: 600 !important; padding: 14px 16px !important; font-size: 0.85rem !important; letter-spacing: 0.04em !important; text-transform: uppercase !important; }
.cart tbody tr { background: var(--nx-white) !important; border-bottom: 1px solid var(--nx-border) !important; transition: var(--nx-transition) !important; }
.cart tbody tr:hover { background: var(--nx-cream) !important; }
.cart .action.action-delete { color: #e74c3c !important; font-size: 0.8rem !important; font-weight: 600 !important; }
.cart .action.action-delete:hover { color: #c0392b !important; }

/* ── CHECKOUT ────────────────────────────────────────────────────── */
.opc-wrapper .step-title {
  border-bottom: 2px solid var(--nx-forest) !important;
  color: var(--nx-forest) !important;
  font-weight: 700 !important;
  padding-bottom: 12px !important;
  margin-bottom: 20px !important;
}
.checkout-shipping-method .radio:checked + .label {
  border-color: var(--nx-forest) !important;
  background: rgba(28,61,53,0.04) !important;
}
#checkout-shipping-method-load .row { padding: 12px 16px !important; border: 2px solid var(--nx-border) !important; border-radius: var(--nx-radius-sm) !important; margin-bottom: 8px !important; transition: var(--nx-transition) !important; }
#checkout-shipping-method-load .row:hover { border-color: var(--nx-forest) !important; }

/* ── MINI CART ───────────────────────────────────────────────────── */
.minicart-wrapper .block-minicart {
  border-radius: var(--nx-radius) !important;
  border: 1px solid var(--nx-border) !important;
  box-shadow: var(--nx-shadow-md) !important;
}
.minicart-wrapper .block-minicart .block-title {
  background: var(--nx-forest) !important;
  color: var(--nx-white) !important;
  padding: 16px 20px !important;
  border-radius: var(--nx-radius) var(--nx-radius) 0 0 !important;
  font-weight: 700 !important;
  font-size: 1rem !important;
}
.minicart-wrapper .actions .action.primary.checkout {
  background: var(--nx-gold) !important;
  border-color: var(--nx-gold) !important;
  color: var(--nx-white) !important;
  width: 100% !important;
  text-align: center !important;
  padding: 14px !important;
  font-size: 1rem !important;
  border-radius: var(--nx-radius-sm) !important;
}
.minicart-wrapper .actions .action.primary.checkout:hover { background: var(--nx-gold-dk) !important; }

/* ── BREADCRUMBS ─────────────────────────────────────────────────── */
.breadcrumbs { background: transparent !important; padding: 12px 0 !important; }
.breadcrumbs .item a { color: var(--nx-forest) !important; font-size: 0.82rem !important; text-decoration: none !important; }
.breadcrumbs .item a:hover { color: var(--nx-gold-dk) !important; }
.breadcrumbs .item:not(:last-child)::after { color: var(--nx-gray-lt) !important; margin: 0 6px !important; }

/* ── MESSAGES / ALERTS ───────────────────────────────────────────── */
.message.success { background: #e8f5e9 !important; color: #2e7d32 !important; border-left: 4px solid #4caf50 !important; border-radius: var(--nx-radius-sm) !important; padding: 12px 16px !important; font-weight: 500 !important; }
.message.error { background: #fdecea !important; color: #c62828 !important; border-left: 4px solid #ef5350 !important; border-radius: var(--nx-radius-sm) !important; padding: 12px 16px !important; font-weight: 500 !important; }
.message.notice { background: #fff8e1 !important; color: #f57f17 !important; border-left: 4px solid #ffc107 !important; border-radius: var(--nx-radius-sm) !important; padding: 12px 16px !important; font-weight: 500 !important; }

/* ── FOOTER ──────────────────────────────────────────────────────── */
.page-footer { background: var(--nx-forest) !important; color: rgba(255,255,255,0.8) !important; margin-top: 60px !important; }
.footer.content { max-width: 1400px !important; margin: 0 auto !important; padding: 40px 32px !important; }
.footer.content a { color: rgba(255,255,255,0.7) !important; text-decoration: none !important; transition: var(--nx-transition) !important; }
.footer.content a:hover { color: var(--nx-gold-lt) !important; }

/* ── RESPONSIVE MOBILE ───────────────────────────────────────────── */
@media (max-width: 768px) {
  .page-header .header.content {
    padding: 8px 16px !important;
    min-height: 56px !important;
    gap: 10px !important;
  }
  .logo img { height: 36px !important; }
  .block-search { max-width: 100% !important; }
  .page-main { padding: 0 16px !important; }
  .navigation { padding: 0 16px !important; }
}

/* ── FORMS ───────────────────────────────────────────────────────── */
input[type="text"],
input[type="email"],
input[type="password"],
input[type="tel"],
select,
textarea {
  border: 2px solid var(--nx-border) !important;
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
  box-shadow: 0 0 0 3px rgba(28,61,53,0.1) !important;
}
label { font-weight: 600 !important; color: var(--nx-charcoal) !important; font-size: 0.875rem !important; margin-bottom: 6px !important; display: block !important; }

/* ── WHATSAPP FLOAT BUTTON ───────────────────────────────────────── */
.nx-whatsapp-float {
  position: fixed !important;
  bottom: 24px !important;
  right: 24px !important;
  width: 56px !important;
  height: 56px !important;
  background: #25D366 !important;
  border-radius: 50% !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  box-shadow: 0 4px 20px rgba(37,211,102,0.4) !important;
  z-index: 8999 !important;
  transition: var(--nx-transition) !important;
  text-decoration: none !important;
  animation: wa-pulse 2.5s infinite !important;
}
.nx-whatsapp-float:hover {
  transform: scale(1.12) !important;
  box-shadow: 0 8px 32px rgba(37,211,102,0.5) !important;
  animation: none !important;
}
.nx-whatsapp-float svg { width: 28px !important; height: 28px !important; fill: white !important; }
@keyframes wa-pulse {
  0%, 100% { box-shadow: 0 4px 20px rgba(37,211,102,0.4); }
  50% { box-shadow: 0 4px 32px rgba(37,211,102,0.7), 0 0 0 8px rgba(37,211,102,0.1); }
}
</style>

<script>
// Inject WhatsApp floating button
document.addEventListener('DOMContentLoaded', function() {
    if (!document.querySelector('.nx-whatsapp-float')) {
        var btn = document.createElement('a');
        btn.href = 'https://wa.me/6281234567890?text=Halo%20NexMart%2C%20saya%20ingin%20bertanya%20tentang%20produk';
        btn.target = '_blank';
        btn.rel = 'noopener noreferrer';
        btn.className = 'nx-whatsapp-float';
        btn.innerHTML = '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
        document.body.appendChild(btn);
    }
});
</script>
ENDCSS;

// =====================================================================
// FIX SHIPPING: Pastikan flat rate benar-benar bisa dipakai
// =====================================================================
$shippingFixes = [
    // Flat rate - aktifkan dan konfigurasi dengan benar
    ['carriers/flatrate/active',           '1'],
    ['carriers/flatrate/title',            'Biaya Pengiriman'],
    ['carriers/flatrate/name',             'Jasa Kurir (JNE / J&T / GoSend)'],
    ['carriers/flatrate/price',            '15000'],
    ['carriers/flatrate/handling_type',    'F'],
    ['carriers/flatrate/handling_fee',     '0'],
    ['carriers/flatrate/type',             'I'],  // per item, bukan per order
    ['carriers/flatrate/sallowspecific',   '0'],  // all countries
    ['carriers/flatrate/sort_order',       '5'],
    
    // Free shipping - aktifkan juga untuk testing
    ['carriers/freeshipping/active',           '1'],
    ['carriers/freeshipping/title',            'Pengiriman'],
    ['carriers/freeshipping/name',             'Gratis Ongkir (Testing)'],
    ['carriers/freeshipping/free_shipping_subtotal', '0'],  // gratis untuk semua nilai order
    ['carriers/freeshipping/sallowspecific',   '0'],
    ['carriers/freeshipping/sort_order',       '1'],
    
    // Nonaktifkan rajaongkir sementara (tidak bisa diakses dari localhost)
    ['carriers/rajaongkir/active',         '0'],
    
    // Pastikan bank transfer aktif sebagai payment
    ['payment/banktransfer/active',        '1'],
    ['payment/banktransfer/title',         'Transfer Bank Manual'],
    ['payment/banktransfer/instructions',  "Transfer ke salah satu rekening berikut:\n\nBank BCA\nNo. Rek: 1234-5678-90\nA/n: NexMart Pet Shop\n\nBank Mandiri\nNo. Rek: 0987-6543-21\nA/n: NexMart Pet Shop\n\nSetelah transfer, kirim bukti pembayaran via WhatsApp ke: 0812-3456-7890"],
    ['payment/banktransfer/order_status',  'pending'],
    ['payment/banktransfer/sort_order',    '1'],
    
    // Checkout settings
    ['checkout/options/guest_checkout',    '1'],  // boleh checkout tanpa login
    ['checkout/options/onepage_checkout_enabled', '1'],
    
    // Tax - matikan kalau tidak perlu untuk testing
    ['tax/calculation/shipping_includes_tax', '0'],
];

echo "=== Menyimpan perbaikan konfigurasi shipping & payment ===\n\n";
$stmt = $pdo->prepare("
    INSERT INTO core_config_data (scope, scope_id, path, value)
    VALUES ('default', 0, :path, :value)
    ON DUPLICATE KEY UPDATE value = VALUES(value)
");

foreach ($shippingFixes as [$path, $value]) {
    $stmt->execute([':path' => $path, ':value' => $value]);
    echo "  [OK] {$path} = {$value}\n";
}

// =====================================================================
// SAVE CSS
// =====================================================================
echo "\n=== Menyimpan CSS kustom v6.0 ===\n";
$cssStmt = $pdo->prepare("
    INSERT INTO core_config_data (scope, scope_id, path, value)
    VALUES ('default', 0, 'design/head/includes', :value)
    ON DUPLICATE KEY UPDATE value = VALUES(value)
");
$cssStmt->execute([':value' => $customCss]);
echo "  [OK] Custom CSS v6.0 tersimpan (" . strlen($customCss) . " bytes)\n";

// =====================================================================
// FLUSH CACHE
// =====================================================================
echo "\n=== Flushing cache ===\n";
passthru('php bin/magento cache:flush 2>&1');

echo "\n\n=== ✅ SEMUA PERBAIKAN SELESAI ===\n";
echo "Perubahan yang diterapkan:\n";
echo "  1. ✅ Fix modal/popup z-index (popup hapus item tidak lagi tertutup)\n";
echo "  2. ✅ Header lebih compact (64px) dengan sticky yang benar\n";
echo "  3. ✅ Free Shipping diaktifkan (untuk testing checkout)\n";
echo "  4. ✅ Flat Rate dikonfigurasi ulang (Rp15.000/item)\n";
echo "  5. ✅ RajaOngkir dinonaktifkan sementara (tidak bisa akses API dari localhost)\n";
echo "  6. ✅ Bank Transfer dikonfigurasi lengkap dengan instruksi\n";
echo "  7. ✅ Guest checkout diaktifkan\n";
echo "  8. ✅ WhatsApp float button tetap ada\n";
echo "\nKunjungi http://nexmart.test/ dan tekan Ctrl+Shift+R\n";
