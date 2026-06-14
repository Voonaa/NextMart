<?php
/**
 * ============================================================
 *  NEXMART — SETUP UTAMA
 *  Buat Kategori + Set Logo + Styling Frontend
 *
 *  Cara pakai:
 *    php setup_nexmart.php
 *
 *  Edit bagian KONFIGURASI di bawah sesuai kebutuhan.
 * ============================================================
 */
require __DIR__ . '/app/bootstrap.php';

set_time_limit(0);
ini_set('memory_limit', '512M');

$bootstrap = \Magento\Framework\App\Bootstrap::create(BP, $_SERVER);
$om        = $bootstrap->getObjectManager();
$om->get(\Magento\Framework\App\State::class)->setAreaCode('adminhtml');

// ─── KONFIGURASI — Edit di sini ───────────────────────────────
$LOGO_FILE     = 'nexmart_logo.png'; // nama file logo di pub/media/logo/
$LOGO_ALT      = 'NexMart Pet Shop';
$LOGO_WIDTH    = '200';
$LOGO_HEIGHT   = '60';

// 6 Kategori (urutan bebas)
$CATEGORIES = [
    'Makanan Kucing',
    'Makanan Anjing',
    'Snack & Treat Hewan',
    'Mainan Hewan',
    'Perawatan Hewan',
    'Aksesoris Hewan',
];

// Nama toko / parent category
$STORE_NAME = 'Pet Shop';
// ──────────────────────────────────────────────────────────────

$categoryFactory    = $om->get(\Magento\Catalog\Model\CategoryFactory::class);
$categoryRepository = $om->get(\Magento\Catalog\Api\CategoryRepositoryInterface::class);
$configWriter       = $om->get(\Magento\Framework\App\Config\Storage\WriterInterface::class);
$pageCollection     = $om->get(\Magento\Cms\Model\ResourceModel\Page\CollectionFactory::class);
$pageRepository     = $om->get(\Magento\Cms\Api\PageRepositoryInterface::class);
$storeManager       = $om->get(\Magento\Store\Model\StoreManagerInterface::class);

echo "============================================================\n";
echo "  NexMart Pet Shop — Setup Kategori, Logo & Frontend        \n";
echo "============================================================\n\n";

// ─── LANGKAH 1: Buat Parent Category ─────────────────────────
echo "--- [1/3] Membuat Kategori...\n";

$rootCatId = $storeManager->getStore()->getRootCategoryId(); // biasanya 2

$parent = $categoryFactory->create();
$parent->setName($STORE_NAME);
$parent->setParentId($rootCatId);
$parent->setIsActive(true);
$parent->setIsAnchor(true);
$parent->setIncludeInMenu(true);
$parent->setDisplayMode('PRODUCTS');
$parent = $categoryRepository->save($parent);
$parentId = $parent->getId();
echo "  ✅ Parent: \"{$STORE_NAME}\" (ID: {$parentId})\n";

// Buat sub-kategori
$createdCategories = [];
foreach ($CATEGORIES as $catName) {
    // Generate url_key aman dari nama
    $urlKey = strtolower(preg_replace(
        ['/[^a-z0-9\s-]/i', '/[\s]+/'],
        ['', '-'],
        iconv('UTF-8', 'ASCII//TRANSLIT', $catName)
    ));
    $urlKey = trim($urlKey, '-');

    $cat = $categoryFactory->create();
    $cat->setName($catName);
    $cat->setParentId($parentId);
    $cat->setIsActive(true);
    $cat->setIsAnchor(true);
    $cat->setIncludeInMenu(true);
    $cat->setDisplayMode('PRODUCTS');
    $cat->setUrlKey($urlKey);
    $cat = $categoryRepository->save($cat);

    $createdCategories[$catName] = $cat->getId();
    echo "  ✅ Sub-kategori: \"{$catName}\" (ID: {$cat->getId()}, URL: {$urlKey})\n";
}

echo "\n";

// ─── LANGKAH 2: Set Logo ─────────────────────────────────────
echo "--- [2/3] Mengatur Logo...\n";

$logoPath = BP . '/pub/media/logo/' . $LOGO_FILE;
if (file_exists($logoPath)) {
    try {
        $scope = \Magento\Framework\App\Config\ScopeConfigInterface::SCOPE_TYPE_DEFAULT;
        $configWriter->save('design/header/logo_src',    'logo/' . $LOGO_FILE, $scope, 0);
        $configWriter->save('design/header/logo_alt',    $LOGO_ALT,            $scope, 0);
        $configWriter->save('design/header/logo_width',  $LOGO_WIDTH,          $scope, 0);
        $configWriter->save('design/header/logo_height', $LOGO_HEIGHT,         $scope, 0);
        echo "  ✅ Logo \"{$LOGO_FILE}\" berhasil diset!\n\n";
    } catch (\Exception $e) {
        echo "  ❌ Gagal set logo: " . $e->getMessage() . "\n\n";
    }
} else {
    echo "  ⚠  File logo tidak ditemukan di: {$logoPath}\n";
    echo "     Upload logo Anda ke folder: pub/media/logo/{$LOGO_FILE}\n\n";
}

// ─── LANGKAH 3: Update Homepage ──────────────────────────────
echo "--- [3/3] Mengatur Homepage...\n";

// Buat HTML kategori cards
$catCardsHtml = '';
$catIcons = [
    'Makanan Kucing'    => '🐱',
    'Makanan Anjing'    => '🐶',
    'Snack & Treat Hewan' => '🍬',
    'Snack &amp; Treat Hewan' => '🍬',
    'Mainan Hewan'      => '🎾',
    'Perawatan Hewan'   => '🛁',
    'Aksesoris Hewan'   => '🎀',
];
foreach ($createdCategories as $name => $id) {
    $urlKey = strtolower(preg_replace(
        ['/[^a-z0-9\s-]/i', '/[\s]+/'],
        ['', '-'],
        iconv('UTF-8', 'ASCII//TRANSLIT', $name)
    ));
    $urlKey = trim($urlKey, '-');
    $icon   = $catIcons[$name] ?? '🐾';
    $parentUrlKey = strtolower(preg_replace(
        ['/[^a-z0-9\s-]/i', '/[\s]+/'],
        ['', '-'],
        iconv('UTF-8', 'ASCII//TRANSLIT', $STORE_NAME)
    ));

    $catCardsHtml .= "
        <a href=\"{{store url='{$parentUrlKey}/{$urlKey}.html'}}\" class=\"nx-cat-card\">
            <div class=\"nx-cat-icon\">{$icon}</div>
            <div class=\"nx-cat-name\">" . htmlspecialchars($name) . "</div>
        </a>";
}

$homeContent = '
<style>
@import url("https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap");
.nx-home * { box-sizing: border-box; }
.nx-home { font-family: "Inter", sans-serif; }

/* Hero */
.nx-hero {
    background: linear-gradient(135deg, #1C3D35 0%, #0f2920 100%);
    border-radius: 20px;
    padding: 60px 40px;
    color: white;
    text-align: center;
    margin-bottom: 50px;
    box-shadow: 0 12px 40px rgba(28,61,53,0.25);
    position: relative;
    overflow: hidden;
}
.nx-hero::before {
    content: "🐾";
    position: absolute;
    font-size: 220px;
    opacity: 0.04;
    bottom: -40px; right: -20px;
    line-height: 1;
    pointer-events: none;
}
.nx-badge {
    display: inline-block;
    background: #C9954A; color: #1C3D35;
    padding: 5px 16px; border-radius: 20px;
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1.5px;
    margin-bottom: 18px;
}
.nx-hero h1 {
    font-size: 38px; font-weight: 800;
    line-height: 1.25; color: #fff; margin-bottom: 14px;
}
.nx-hero p {
    font-size: 15px; color: rgba(255,255,255,0.75);
    max-width: 560px; margin: 0 auto 28px; line-height: 1.7;
}
.nx-hero-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
.nx-btn-gold {
    background: #C9954A; color: #1C3D35;
    padding: 12px 26px; border-radius: 30px;
    font-weight: 700; text-decoration: none; font-size: 14px;
    box-shadow: 0 4px 15px rgba(201,149,74,0.35);
    transition: transform .2s;
}
.nx-btn-gold:hover { transform: translateY(-2px); color: #1C3D35; text-decoration: none; }
.nx-btn-outline {
    background: transparent; color: #C9954A;
    padding: 12px 26px; border-radius: 30px;
    font-weight: 700; text-decoration: none; font-size: 14px;
    border: 2px solid #C9954A; transition: transform .2s;
}
.nx-btn-outline:hover { transform: translateY(-2px); color: #C9954A; text-decoration: none; }

/* Section heading */
.nx-heading { text-align: center; margin-bottom: 30px; }
.nx-heading .nx-tag {
    display: inline-block;
    background: rgba(201,149,74,0.12); color: #C9954A;
    padding: 4px 14px; border-radius: 20px;
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1.5px;
    margin-bottom: 10px;
}
.nx-heading h2 { font-size: 26px; font-weight: 800; color: #1C3D35; margin-bottom: 6px; }
.nx-heading p { color: #888; font-size: 14px; }

/* Category Grid */
.nx-cat-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px; margin-bottom: 50px;
}
@media (min-width: 600px) { .nx-cat-grid { grid-template-columns: repeat(3, 1fr); } }
@media (min-width: 900px) { .nx-cat-grid { grid-template-columns: repeat(6, 1fr); } }

.nx-cat-card {
    display: flex; flex-direction: column; align-items: center;
    background: #fff; border-radius: 16px;
    border: 2px solid #f0f0f0; padding: 24px 12px;
    text-align: center; text-decoration: none; color: #333;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    transition: all .25s ease; gap: 10px;
}
.nx-cat-card:hover {
    border-color: #C9954A; transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(201,149,74,0.18);
    text-decoration: none; color: #1C3D35;
}
.nx-cat-icon {
    width: 60px; height: 60px;
    background: linear-gradient(135deg, #1C3D35, #2d6054);
    border-radius: 50%; display: flex; align-items: center;
    justify-content: center; font-size: 28px;
    box-shadow: 0 4px 12px rgba(28,61,53,0.2);
    transition: transform .25s;
}
.nx-cat-card:hover .nx-cat-icon { transform: scale(1.1); }
.nx-cat-name { font-size: 12px; font-weight: 700; color: #1C3D35; line-height: 1.4; }

/* Features */
.nx-features {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px; margin-bottom: 20px;
}
@media (min-width: 640px) { .nx-features { grid-template-columns: repeat(4, 1fr); } }
.nx-feat {
    background: #fafafa; border: 1px solid #f0f0f0;
    border-radius: 14px; padding: 20px 14px; text-align: center;
}
.nx-feat .icon { font-size: 28px; margin-bottom: 8px; }
.nx-feat strong { display: block; font-size: 12px; font-weight: 700; color: #1C3D35; margin-bottom: 3px; }
.nx-feat span { font-size: 11px; color: #999; }
</style>

<div class="nx-home">

    <div class="nx-hero">
        <div class="nx-badge">🐾 NexMart Pet Shop</div>
        <h1>Kebutuhan Hewan Peliharaan<br>Terlengkap &amp; Terpercaya</h1>
        <p>Pakan bergizi, camilan, mainan interaktif, aksesoris premium, dan perawatan terbaik untuk hewan peliharaan Anda.</p>
        <div class="nx-hero-btns">
            <a href="{{store url=\'pet-shop.html\'}}" class="nx-btn-gold">Lihat Semua Produk</a>
            <a href="{{store url=\'contact\'}}" class="nx-btn-outline">Hubungi Kami</a>
        </div>
    </div>

    <div class="nx-heading">
        <div class="nx-tag">Kategori</div>
        <h2>Semua Kebutuhan Pet Anda</h2>
        <p>6 kategori produk pilihan dari brand terpercaya</p>
    </div>

    <div class="nx-cat-grid">
        ' . $catCardsHtml . '
    </div>

    <div class="nx-features">
        <div class="nx-feat">
            <div class="icon">🚚</div>
            <strong>Pengiriman Cepat</strong>
            <span>Same day tersedia</span>
        </div>
        <div class="nx-feat">
            <div class="icon">✅</div>
            <strong>Produk Original</strong>
            <span>100% resmi & terpercaya</span>
        </div>
        <div class="nx-feat">
            <div class="icon">💬</div>
            <strong>Konsultasi Gratis</strong>
            <span>WhatsApp 24 jam</span>
        </div>
        <div class="nx-feat">
            <div class="icon">🔒</div>
            <strong>Belanja Aman</strong>
            <span>Transaksi terlindungi</span>
        </div>
    </div>

</div>
';

try {
    $collection = $pageCollection->create();
    $collection->addFieldToFilter('identifier', 'home');
    $homePage = $collection->getFirstItem();
    if ($homePage->getId()) {
        $page = $pageRepository->getById($homePage->getId());
        $page->setTitle('NexMart Pet Shop — Toko Hewan Peliharaan Online');
        $page->setContent($homeContent);
        $page->setIsActive(1);
        $page->setPageLayout('1column');
        $pageRepository->save($page);
        echo "  ✅ Homepage berhasil diperbarui dengan semua kategori.\n\n";
    }
} catch (\Exception $e) {
    echo "  ❌ Gagal update homepage: " . $e->getMessage() . "\n\n";
}

// ─── Flush Cache ──────────────────────────────────────────────
echo "--- Flush Cache & Reindex...\n";
try {
    $cacheManager = $om->get(\Magento\Framework\App\Cache\Manager::class);
    $cacheManager->flush($cacheManager->getAvailableTypes());
    echo "  ✅ Cache berhasil di-flush.\n";
} catch (\Exception $e) {
    echo "  ⚠  Cache: " . $e->getMessage() . "\n";
}

// ─── Summary ─────────────────────────────────────────────────
echo "\n============================================================\n";
echo "  ✅ SETUP SELESAI!\n\n";
echo "  Kategori yang dibuat:\n";
foreach ($createdCategories as $name => $id) {
    echo "    • {$name} (ID: {$id})\n";
}
echo "\n  Selanjutnya:\n";
echo "    1. Upload logo ke: pub/media/logo/{$LOGO_FILE}\n";
echo "    2. Tambahkan produk manual via Admin Panel\n";
echo "       Admin: http://nexmart.test/admin_a8beyl1/\n";
echo "    3. Buka toko: http://nexmart.test/\n";
echo "============================================================\n\n";
