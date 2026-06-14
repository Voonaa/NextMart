<?php
/**
 * ============================================================
 *  NEXMART — FULL RESET SCRIPT
 *  Hapus semua produk custom & kategori, reset homepage ke default
 * ============================================================
 */
require __DIR__ . '/app/bootstrap.php';

set_time_limit(0);
ini_set('memory_limit', '1024M');

$bootstrap    = \Magento\Framework\App\Bootstrap::create(BP, $_SERVER);
$om           = $bootstrap->getObjectManager();
$om->get(\Magento\Framework\App\State::class)->setAreaCode('adminhtml');

$productRepository  = $om->get(\Magento\Catalog\Api\ProductRepositoryInterface::class);
$categoryRepository = $om->get(\Magento\Catalog\Api\CategoryRepositoryInterface::class);
$productCollection  = $om->get(\Magento\Catalog\Model\ResourceModel\Product\CollectionFactory::class);
$categoryCollection = $om->get(\Magento\Catalog\Model\ResourceModel\Category\CollectionFactory::class);
$pageCollection     = $om->get(\Magento\Cms\Model\ResourceModel\Page\CollectionFactory::class);
$pageRepository     = $om->get(\Magento\Cms\Api\PageRepositoryInterface::class);
$registry           = $om->get(\Magento\Framework\Registry::class);
$configWriter       = $om->get(\Magento\Framework\App\Config\Storage\WriterInterface::class);

echo "============================================================\n";
echo "  NexMart — Full Reset (Produk, Kategori, Homepage, Logo)   \n";
echo "============================================================\n\n";

$registry->register('isSecureArea', true);

// ── 1. Hapus Semua Produk ────────────────────────────────────
echo "--- [1/4] Menghapus semua produk...\n";
$products = $productCollection->create()->addAttributeToSelect('sku');
$count = 0;
foreach ($products as $p) {
    try {
        $productRepository->deleteById($p->getSku());
        echo "  🗑  Dihapus: {$p->getSku()}\n";
        $count++;
    } catch (\Exception $e) {
        echo "  ⚠  Gagal hapus {$p->getSku()}: " . $e->getMessage() . "\n";
    }
}
echo "  ✅ Total produk dihapus: {$count}\n\n";

// ── 2. Hapus Semua Kategori Custom (ID > 2) ──────────────────
echo "--- [2/4] Menghapus semua kategori custom (ID > 2)...\n";
$categories = $categoryCollection->create()
    ->addAttributeToFilter('entity_id', ['gt' => 2])
    ->setOrder('level', 'DESC'); // hapus dari level terdalam dulu
$count = 0;
foreach ($categories as $cat) {
    try {
        $categoryRepository->deleteByIdentifier($cat->getId());
        echo "  🗑  Dihapus: [{$cat->getId()}] {$cat->getName()}\n";
        $count++;
    } catch (\Exception $e) {
        echo "  ⚠  Gagal hapus kategori [{$cat->getId()}]: " . $e->getMessage() . "\n";
    }
}
echo "  ✅ Total kategori dihapus: {$count}\n\n";

$registry->unregister('isSecureArea');

// ── 3. Reset Homepage ke Default Magento ─────────────────────
echo "--- [3/4] Reset homepage ke default Magento...\n";
try {
    $collection = $pageCollection->create();
    $collection->addFieldToFilter('identifier', 'home');
    $homePage = $collection->getFirstItem();
    if ($homePage->getId()) {
        $page = $pageRepository->getById($homePage->getId());
        $page->setTitle('Home Page');
        $page->setContent('<p>Welcome to NexMart Pet Shop!</p>');
        $page->setIsActive(1);
        $page->setPageLayout('1column');
        $pageRepository->save($page);
        echo "  ✅ Homepage berhasil di-reset ke default.\n\n";
    } else {
        echo "  ⚠  Homepage tidak ditemukan.\n\n";
    }
} catch (\Exception $e) {
    echo "  ❌ Gagal reset homepage: " . $e->getMessage() . "\n\n";
}

// ── 4. Reset Logo ke Default Magento ─────────────────────────
echo "--- [4/4] Reset logo ke default Magento...\n";
try {
    $configWriter->delete('design/header/logo_src');
    $configWriter->delete('design/header/logo_alt');
    $configWriter->delete('design/header/logo_width');
    $configWriter->delete('design/header/logo_height');
    echo "  ✅ Logo dikembalikan ke default Magento.\n\n";
} catch (\Exception $e) {
    echo "  ⚠  Gagal reset logo: " . $e->getMessage() . "\n\n";
}

// ── Flush Cache & Reindex ─────────────────────────────────────
echo "--- Membersihkan cache & reindex...\n";
try {
    $cacheManager = $om->get(\Magento\Framework\App\Cache\Manager::class);
    $cacheManager->flush($cacheManager->getAvailableTypes());
    echo "  ✅ Cache di-flush.\n";
} catch (\Exception $e) {
    echo "  ⚠  Cache flush: " . $e->getMessage() . "\n";
}

echo "\n============================================================\n";
echo "  ✅ RESET SELESAI! Magento sekarang bersih.\n";
echo "  Jalankan: php setup_nexmart.php  untuk setup ulang.\n";
echo "============================================================\n\n";
