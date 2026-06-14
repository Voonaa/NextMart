<?php
/**
 * ============================================================
 *  NEXMART — ADD PRODUCTS
 *  Menambahkan 30 produk ke 6 kategori NexMart Pet Shop
 *
 *  Cara pakai:
 *    php add_products.php
 *
 *  Category IDs (hasil setup_nexmart.php):
 *    33 = Makanan Kucing
 *    34 = Makanan Anjing
 *    35 = Snack & Treat Hewan
 *    36 = Mainan Hewan
 *    37 = Perawatan Hewan
 *    38 = Aksesoris Hewan
 * ============================================================
 */
require __DIR__ . '/app/bootstrap.php';

set_time_limit(0);
ini_set('memory_limit', '2048M');

$bootstrap = \Magento\Framework\App\Bootstrap::create(BP, $_SERVER);
$om        = $bootstrap->getObjectManager();
$om->get(\Magento\Framework\App\State::class)->setAreaCode('adminhtml');

$productFactory    = $om->get(\Magento\Catalog\Model\ProductFactory::class);
$productRepository = $om->get(\Magento\Catalog\Api\ProductRepositoryInterface::class);

echo "============================================================\n";
echo "  NexMart Pet Shop — Import 30 Produk                       \n";
echo "============================================================\n\n";

// ─── DATA 30 PRODUK ───────────────────────────────────────────
// Ubah category_id jika ID kategori berbeda setelah dijalankan ulang setup_nexmart.php
$products = [

    // ══ 1. MAKANAN KUCING (cat_id: 33) ══════════════════════
    [
        'sku'        => 'MC-001',
        'name'       => 'Bolt Salmon Cat Food Freshpack 800g',
        'cat_id'     => 33,
        'price'      => 28000,
        'weight'     => 0.8,
        'qty'        => 100,
        'image'      => 'MC-001.jpg',
        'short_desc' => 'Pakan kering kucing Bolt rasa salmon 800g. Diperkaya taurin, antioksidan, dan Omega-6 untuk kesehatan bulu dan mengurangi bau kotoran kucing.',
        'desc'       => 'Bolt Salmon Cat Food Freshpack 800g dirancang khusus untuk memenuhi nutrisi harian kucing dewasa. Mengandung protein tinggi untuk membangun otot sehat, asam lemak Omega-6 untuk bulu indah dan berkilau. Tambahan taurin menjaga fungsi penglihatan dan jantung tetap prima. Ekstrak Yucca mengurangi bau kotoran kucing secara signifikan.',
        'url_key'    => 'bolt-salmon-cat-food-freshpack-800g',
        'meta_title' => 'Bolt Salmon Cat Food Freshpack 800g | NexMart Pet Shop',
        'meta_desc'  => 'Beli Bolt Salmon Cat Food Freshpack 800g di NexMart. Pakan kucing kering rasa salmon berkualitas tinggi, kaya Omega-6 untuk bulu indah dan sehat.',
    ],
    [
        'sku'        => 'MC-002',
        'name'       => 'Me-O Adult Ocean Fish 1.1kg',
        'cat_id'     => 33,
        'price'      => 65000,
        'weight'     => 1.1,
        'qty'        => 80,
        'image'      => 'MC-002.jpg',
        'short_desc' => 'Makanan kering kucing Me-O rasa Ocean Fish 1.1kg. Mengandung nutrisi lengkap, vitamin C, kalsium, dan taurin untuk meningkatkan kesehatan mata serta sistem kekebalan tubuh.',
        'desc'       => 'Me-O Adult Ocean Fish 1.1kg adalah makanan kucing kering premium dengan cita rasa ikan laut segar. Formula rendah natrium membantu mengurangi risiko penyakit ginjal dan batu saluran kemih. Kombinasi kalsium, fosfor, dan vitamin D memperkuat struktur tulang dan gigi kucing agar tetap aktif dan ceria.',
        'url_key'    => 'me-o-adult-ocean-fish-1-1kg',
        'meta_title' => 'Me-O Adult Ocean Fish 1.1kg | NexMart Pet Shop',
        'meta_desc'  => 'Jual Me-O Adult Ocean Fish 1.1kg untuk kucing kesayangan Anda. Formula kaya taurin dan vitamin C untuk kesehatan mata dan imunitas kucing optimal.',
    ],
    [
        'sku'        => 'MC-003',
        'name'       => 'Royal Canin Persian Adult 400g',
        'cat_id'     => 33,
        'price'      => 105000,
        'weight'     => 0.4,
        'qty'        => 50,
        'image'      => 'MC-003.jpg',
        'short_desc' => 'Pakan premium khusus kucing Persia dewasa 400g. Kibble berbentuk kacang almond untuk memudahkan kucing Persia makan dan mendukung keindahan bulu panjangnya.',
        'desc'       => 'Royal Canin Persian Adult 400g dirancang khusus untuk kucing ras Persia usia di atas 12 bulan. Diperkaya Omega-3 (EPA/DHA) dan Omega-6 untuk menutrisi kulit dan menjaga keindahan bulu panjang yang tebal. Kandungan serat khusus membantu membatasi pembentukan hairball di saluran pencernaan.',
        'url_key'    => 'royal-canin-persian-adult-400g',
        'meta_title' => 'Royal Canin Persian Adult 400g | NexMart Pet Shop',
        'meta_desc'  => 'Beli Royal Canin Persian Adult 400g di NexMart. Nutrisi terbaik khusus kucing ras Persia untuk mengontrol hairball dan memperindah bulu panjang.',
    ],
    [
        'sku'        => 'MC-004',
        'name'       => 'Pro Plan Adult Salmon & Tuna 1.5kg',
        'cat_id'     => 33,
        'price'      => 245000,
        'weight'     => 1.5,
        'qty'        => 40,
        'image'      => 'MC-004.jpg',
        'short_desc' => 'Makanan kering kucing premium Pro Plan rasa Salmon & Tuna 1.5kg. Formula Optirenal untuk menjaga kesehatan ginjal dan melindungi sistem kekebalan tubuh kucing.',
        'desc'       => 'Pro Plan Adult Salmon & Tuna 1.5kg menggabungkan nutrisi penting dengan kelezatan rasa salmon dan tuna asli. Mengandung Optirenal, perpaduan antioksidan dan asam lemak esensial yang terbukti secara klinis membantu meningkatkan kesehatan ginjal kucing. Diperkaya prebiotik alami untuk meningkatkan kesehatan pencernaan.',
        'url_key'    => 'pro-plan-adult-salmon-tuna-1-5kg',
        'meta_title' => 'Pro Plan Adult Salmon & Tuna 1.5kg | NexMart Pet Shop',
        'meta_desc'  => 'Jual Pro Plan Adult Salmon & Tuna 1.5kg dengan formula Optirenal untuk kesehatan ginjal dan pencernaan kucing dewasa Anda di NexMart.',
    ],
    [
        'sku'        => 'MC-005',
        'name'       => 'Royal Canin Mother & Babycat 2kg',
        'cat_id'     => 33,
        'price'      => 350000,
        'weight'     => 2.0,
        'qty'        => 30,
        'image'      => 'MC-005.jpg',
        'short_desc' => 'Pakan kering khusus untuk induk kucing menyusui dan anak kucing usia 1-4 bulan 2kg. Kibble mikro mudah melunak untuk transisi dari susu ke makanan padat.',
        'desc'       => 'Royal Canin Mother & Babycat 2kg memberikan dukungan nutrisi lengkap untuk induk kucing selama masa kehamilan dan menyusui, serta anak kucing yang sedang tumbuh pesat. Dilengkapi kompleks antioksidan termasuk vitamin E untuk mendukung sistem pertahanan alami anak kucing.',
        'url_key'    => 'royal-canin-mother-babycat-2kg',
        'meta_title' => 'Royal Canin Mother & Babycat 2kg | NexMart Pet Shop',
        'meta_desc'  => 'Temukan Royal Canin Mother & Babycat 2kg di NexMart. Pakan terbaik untuk anak kucing 1-4 bulan dan nutrisi induk kucing menyusui.',
    ],

    // ══ 2. MAKANAN ANJING (cat_id: 34) ══════════════════════
    [
        'sku'        => 'MA-001',
        'name'       => 'Pedigree Adult Beef & Vegetables 3kg',
        'cat_id'     => 34,
        'price'      => 125000,
        'weight'     => 3.0,
        'qty'        => 50,
        'image'      => 'MA-001.png',
        'short_desc' => 'Makanan kering anjing Pedigree rasa daging sapi dan sayuran 3kg. Nutrisi seimbang dengan 5 tanda kesehatan untuk kulit berkilau, tulang kuat, dan sistem imun.',
        'desc'       => 'Pedigree Adult Beef & Vegetables 3kg adalah pilihan pakan kering lezat dan bernutrisi lengkap untuk anjing dewasa usia 1 tahun ke atas. Formula ini dirancang dengan paduan protein daging sapi berkualitas dan sayuran sehat. Mengandung asam lemak Omega-6 dan zinc untuk memelihara kesehatan kulit dan bulu yang berkilau.',
        'url_key'    => 'pedigree-adult-beef-vegetables-3kg',
        'meta_title' => 'Pedigree Adult Beef & Vegetables 3kg | NexMart Pet Shop',
        'meta_desc'  => 'Dapatkan Pedigree Adult Beef & Vegetables 3kg di NexMart. Nutrisi harian lengkap dengan daging sapi dan sayuran untuk daya tahan tubuh anjing dewasa.',
    ],
    [
        'sku'        => 'MA-002',
        'name'       => 'Royal Canin Medium Adult 4kg',
        'cat_id'     => 34,
        'price'      => 310000,
        'weight'     => 4.0,
        'qty'        => 25,
        'image'      => 'MA-002.png',
        'short_desc' => 'Makanan anjing premium Royal Canin Medium Adult 4kg untuk anjing ras sedang (11-25 kg). Meningkatkan pertahanan alami tubuh, kesehatan pencernaan, serta keindahan kulit & bulu.',
        'desc'       => 'Royal Canin Medium Adult 4kg diformulasikan khusus untuk memenuhi kebutuhan gizi anjing dewasa ras sedang usia 12 bulan hingga 7 tahun. Diperkaya kompleks antioksidan sinergis dan mannan-oligosakarida untuk memperkuat sistem pertahanan alami tubuh anjing. Asam lemak EPA-DHA menjaga kesehatan kulit dan kilau bulu.',
        'url_key'    => 'royal-canin-medium-adult-4kg',
        'meta_title' => 'Royal Canin Medium Adult 4kg | NexMart Pet Shop',
        'meta_desc'  => 'Beli Royal Canin Medium Adult 4kg di NexMart. Pakan premium anjing ras sedang untuk menjaga berat badan ideal dan kekebalan tubuh optimal.',
    ],
    [
        'sku'        => 'MA-003',
        'name'       => 'Purina Pro Plan Puppy Chicken 1.5kg',
        'cat_id'     => 34,
        'price'      => 215000,
        'weight'     => 1.5,
        'qty'        => 40,
        'image'      => 'MA-003.png',
        'short_desc' => 'Makanan kering anak anjing Purina Pro Plan Puppy Chicken 1.5kg. Mengandung kolostrum alami untuk memperkuat sistem imun anak anjing yang sedang tumbuh.',
        'desc'       => 'Purina Pro Plan Puppy Chicken 1.5kg adalah formula pakan kering anak anjing premium yang mengandung bahan utama daging ayam berkualitas tinggi. Diperkaya kolostrum dari susu induk yang terbukti meningkatkan kekebalan tubuh anak anjing. Mengandung DHA dari minyak ikan alami untuk memelihara kecerdasan otak dan ketajaman penglihatan.',
        'url_key'    => 'purina-pro-plan-puppy-chicken-1-5kg',
        'meta_title' => 'Purina Pro Plan Puppy Chicken 1.5kg | NexMart Pet Shop',
        'meta_desc'  => 'Jual Purina Pro Plan Puppy Chicken 1.5kg di NexMart. Nutrisi tumbuh kembang anak anjing dengan kolostrum alami untuk daya tahan tubuh kuat.',
    ],
    [
        'sku'        => 'MA-004',
        'name'       => 'Ganix Plus Adult Dog Food 3kg',
        'cat_id'     => 34,
        'price'      => 110000,
        'weight'     => 3.0,
        'qty'        => 35,
        'image'      => 'MA-004.png',
        'short_desc' => 'Makanan kering anjing Ganix Plus Adult rasa daging sapi dan domba 3kg. Formula seimbang mudah dicerna untuk memelihara massa otot dan kesehatan pencernaan anjing.',
        'desc'       => 'Ganix Plus Adult Dog Food 3kg menghadirkan rasa gurih daging sapi dan domba pilihan yang diolah secara modern. Diformulasikan khusus untuk anjing dewasa guna mempertahankan vitalitas dan energi harian tanpa risiko obesitas. Serat alami dari gandum utuh membantu melancarkan metabolisme usus.',
        'url_key'    => 'ganix-plus-adult-dog-food-3kg',
        'meta_title' => 'Ganix Plus Adult Dog Food 3kg | NexMart Pet Shop',
        'meta_desc'  => 'Beli Ganix Plus Adult Dog Food 3kg di NexMart. Nutrisi terbaik rasa beef & lamb untuk vitalitas anjing dewasa kesayangan Anda.',
    ],
    [
        'sku'        => 'MA-005',
        'name'       => 'SmartHeart Adult Beef 3kg',
        'cat_id'     => 34,
        'price'      => 95000,
        'weight'     => 3.0,
        'qty'        => 60,
        'image'      => 'MA-005.png',
        'short_desc' => 'Pakan kering anjing SmartHeart Adult rasa daging sapi 3kg. Mengandung minyak ikan (DHA & EPA) untuk meningkatkan fungsi otak dan kesehatan jantung anjing dewasa.',
        'desc'       => 'SmartHeart Adult Beef 3kg dirancang khusus untuk memenuhi semua kebutuhan gizi anjing dewasa. Kandungan asam lemak Omega-3 dan Omega-6 merawat kulit anjing dari dalam agar bulunya tidak gampang rontok. Mengandung lesitin dan kolin untuk merangsang fungsi kognitif otak anjing.',
        'url_key'    => 'smartheart-adult-beef-3kg',
        'meta_title' => 'SmartHeart Adult Beef 3kg | NexMart Pet Shop',
        'meta_desc'  => 'Temukan SmartHeart Adult Beef 3kg di NexMart. Makanan kering anjing dewasa dengan formula DHA & Omega-3 untuk kesehatan bulu dan fungsi otak.',
    ],

    // ══ 3. SNACK & TREAT HEWAN (cat_id: 35) ════════════════
    [
        'sku'        => 'ST-001',
        'name'       => 'Me-O Creamy Treats Tuna',
        'cat_id'     => 35,
        'price'      => 26000,
        'weight'     => 0.06,
        'qty'        => 120,
        'image'      => 'ST-001.png',
        'short_desc' => 'Camilan cair lezat Me-O Creamy Treats rasa tuna untuk kucing. Mengandung taurin, Omega-6, dan Zinc untuk kesehatan mata serta keindahan bulu. (Isi 4 sachet x 15g)',
        'desc'       => 'Me-O Creamy Treats Tuna adalah camilan kucing bertekstur cair yang sangat lezat dan beraroma ikan tuna segar. Sangat cocok digunakan sebagai sarana interaktif untuk mempererat hubungan dengan kucing peliharaan. Diperkaya taurin yang krusial untuk menjaga kesehatan mata kucing, serta Omega-6 dan Seng untuk kulit sehat dan bulu berkilau.',
        'url_key'    => 'me-o-creamy-treats-tuna',
        'meta_title' => 'Me-O Creamy Treats Tuna Isi 4 | NexMart Pet Shop',
        'meta_desc'  => 'Beli Me-O Creamy Treats Tuna isi 4 sachet di NexMart. Camilan cair kucing rasa tuna terfavorit, kaya vitamin untuk menutrisi kulit dan mata kucing.',
    ],
    [
        'sku'        => 'ST-002',
        'name'       => 'CIAO Churu Tuna Recipe',
        'cat_id'     => 35,
        'price'      => 30000,
        'weight'     => 0.056,
        'qty'        => 150,
        'image'      => 'ST-002.png',
        'short_desc' => 'Camilan kucing cair premium CIAO Churu rasa Tuna Recipe asal Jepang. Terbuat dari ikan tuna asli pilihan yang kaya air untuk menjaga kesehatan ginjal kucing. (Isi 4 sachet)',
        'desc'       => 'CIAO Churu Tuna Recipe adalah pelopor camilan cair kucing premium dari Jepang yang terbuat dari ikan tuna berkualitas manusia (human-grade). Mengandung kelembapan tinggi yang sangat penting bagi kucing yang jarang minum air, membantu mencegah pembentukan batu ginjal dan infeksi kemih. Bebas dari pengawet dan pewarna buatan.',
        'url_key'    => 'ciao-churu-tuna-recipe',
        'meta_title' => 'CIAO Churu Tuna Recipe 4x14g | NexMart Pet Shop',
        'meta_desc'  => 'Jual CIAO Churu Tuna Recipe impor Jepang di NexMart. Camilan cair kucing paling disukai dengan formula tinggi hidrasi untuk kesehatan kemih kucing.',
    ],
    [
        'sku'        => 'ST-003',
        'name'       => 'Temptations Seafood Mix 85g',
        'cat_id'     => 35,
        'price'      => 32000,
        'weight'     => 0.085,
        'qty'        => 100,
        'image'      => 'ST-003.png',
        'short_desc' => 'Camilan kucing renyah Temptations rasa Seafood Mix 85g. Tekstur unik garing di luar dengan isian saus krim lembut di dalam yang tak tertahankan untuk kucing Anda.',
        'desc'       => 'Temptations Seafood Mix 85g memberikan pengalaman camilan yang unik bagi kucing dengan kombinasi rasa udang, salmon, dan tuna. Setiap butir camilan hanya memiliki kandungan kurang dari 2 kalori, menjadikannya pilihan hadiah harian yang sehat. Dikemas dalam zipper bag praktis untuk menjaga kerenyahan biskuit agar tetap awet.',
        'url_key'    => 'temptations-seafood-mix-85g',
        'meta_title' => 'Temptations Seafood Mix 85g | NexMart Pet Shop',
        'meta_desc'  => 'Dapatkan Temptations Seafood Mix 85g di NexMart. Camilan kucing renyah di luar, lembut di dalam dengan rasa seafood lezat rendah kalori.',
    ],
    [
        'sku'        => 'ST-004',
        'name'       => 'JerHigh Chicken Stick 70g',
        'cat_id'     => 35,
        'price'      => 29000,
        'weight'     => 0.07,
        'qty'        => 90,
        'image'      => 'ST-004.png',
        'short_desc' => 'Snack stik daging ayam JerHigh Chicken Stick 70g untuk anjing peliharaan. Terbuat dari daging ayam asli berkualitas tinggi, tinggi protein untuk kekuatan otot anjing.',
        'desc'       => 'JerHigh Chicken Stick 70g adalah camilan premium berupa stik kenyal yang terbuat dari daging ayam segar pilihan. Diformulasikan khusus untuk memberikan asupan protein tinggi yang penting untuk memperbaiki serat otot anjing. Aroma panggang alami yang menggugah selera anjing. Sangat cocok sebagai reward positif saat melatih kepatuhan anjing.',
        'url_key'    => 'jerhigh-chicken-stick-70g',
        'meta_title' => 'JerHigh Chicken Stick 70g | NexMart Pet Shop',
        'meta_desc'  => 'Beli JerHigh Chicken Stick 70g di NexMart. Snack stik daging ayam asli kaya protein untuk anjing kesayangan Anda.',
    ],
    [
        'sku'        => 'ST-005',
        'name'       => 'Pedigree Dentastix Medium',
        'cat_id'     => 35,
        'price'      => 19000,
        'weight'     => 0.098,
        'qty'        => 110,
        'image'      => 'ST-005.png',
        'short_desc' => 'Snack pembersih gigi anjing Pedigree Dentastix untuk anjing ras sedang. Desain berbentuk X yang unik membantu mengurangi penumpukan plak dan karang gigi anjing hingga 80%.',
        'desc'       => 'Pedigree Dentastix Medium dirancang khusus sebagai solusi pemeliharaan kesehatan mulut harian bagi anjing berukuran sedang. Bentuk X yang unik dipadukan dengan tekstur abrasif bekerja membersihkan sela-sela gigi anjing. Terbukti secara klinis mengurangi pembentukan plak dan kalkulus penyebab bau mulut anjing hingga 80%.',
        'url_key'    => 'pedigree-dentastix-medium',
        'meta_title' => 'Pedigree Dentastix Medium | NexMart Pet Shop',
        'meta_desc'  => 'Jual Pedigree Dentastix Medium untuk anjing sedang di NexMart. Cegah plak dan karang gigi anjing hingga 80% dengan snack kesehatan mulut harian ini.',
    ],

    // ══ 4. MAINAN HEWAN (cat_id: 36) ════════════════════════
    [
        'sku'        => 'MH-001',
        'name'       => 'Cat Teaser Wand Feather Toy',
        'cat_id'     => 36,
        'price'      => 15000,
        'weight'     => 0.05,
        'qty'        => 100,
        'image'      => 'MH-001.png',
        'short_desc' => 'Tongkat mainan interaktif kucing dengan gantungan bulu ayam alami dan lonceng. Merangsang insting berburu, melatih ketangkasan fisik, dan menghibur kucing agar tidak stres.',
        'desc'       => 'Cat Teaser Wand Feather Toy adalah mainan tongkat pancing kucing yang dirancang untuk merangsang insting pemangsa alami kucing. Dilengkapi dengan bulu alami lembut dan lonceng berbunyi gemerincing yang akan memikat perhatian kucing. Gagang plastik lentur sepanjang 50cm memudahkan bermain bersama kucing tanpa takut terkena cakaran.',
        'url_key'    => 'cat-teaser-wand-feather-toy',
        'meta_title' => 'Cat Teaser Wand Feather Toy | NexMart Pet Shop',
        'meta_desc'  => 'Jual tongkat mainan bulu kucing dengan lonceng di NexMart. Latih kelincahan dan hilangkan stres kucing kesayangan Anda dengan mainan interaktif ini.',
    ],
    [
        'sku'        => 'MH-002',
        'name'       => 'Interactive Smart Cat Ball USB',
        'cat_id'     => 36,
        'price'      => 65000,
        'weight'     => 0.1,
        'qty'        => 50,
        'image'      => 'MH-002.png',
        'short_desc' => 'Bola mainan pintar interaktif untuk kucing dengan pengisian daya USB. Bergerak berputar 360 derajat otomatis dilengkapi lampu LED lembut menarik perhatian kucing.',
        'desc'       => 'Interactive Smart Cat Ball USB adalah mainan bola elektronik modern yang dapat berputar secara mandiri di atas lantai. Ketika menabrak dinding atau sudut ruangan, bola pintar ini akan mengubah arah gerakannya otomatis demi menjaga rasa penasaran kucing. Dibuat dari plastik ABS berkualitas tinggi yang aman digigit dan dicakar kucing.',
        'url_key'    => 'interactive-smart-cat-ball-usb',
        'meta_title' => 'Interactive Smart Cat Ball USB | NexMart Pet Shop',
        'meta_desc'  => 'Beli bola mainan kucing pintar USB otomatis di NexMart. Berputar 360 derajat dengan sensor tabrakan untuk melatih keaktifan kucing Anda saat sendiri.',
    ],
    [
        'sku'        => 'MH-003',
        'name'       => 'Cat Scratching Board Premium',
        'cat_id'     => 36,
        'price'      => 45000,
        'weight'     => 0.6,
        'qty'        => 40,
        'image'      => 'MH-003.jpg',
        'short_desc' => 'Papan garukan kuku kucing premium berbahan kertas corrugated bergelombang padat. Melindungi furnitur sofa rumah Anda dari cakaran kucing peliharaan.',
        'desc'       => 'Cat Scratching Board Premium terbuat dari karton bergelombang padat (corrugated cardboard) 100% ramah lingkungan yang sangat awet untuk mengasah kuku kucing. Papan garukan ini dirancang dengan lekukan ergonomis yang nyaman sehingga sering dijadikan tempat tidur siang favorit bagi kucing.',
        'url_key'    => 'cat-scratching-board-premium',
        'meta_title' => 'Cat Scratching Board Premium | NexMart Pet Shop',
        'meta_desc'  => 'Temukan papan garukan kuku kucing kertas corrugated premium di NexMart. Solusi aman melindungi furnitur sofa rumah dari goresan cakar kucing Anda.',
    ],
    [
        'sku'        => 'MH-004',
        'name'       => 'Cat Tree Scratcher Medium',
        'cat_id'     => 36,
        'price'      => 175000,
        'weight'     => 3.5,
        'qty'        => 20,
        'image'      => 'MH-004.png',
        'short_desc' => 'Rumah mainan panjatan kucing (Cat Tree) ukuran sedang dengan tiang tali rami untuk mengasah cakar. Dilengkapi area kasur gantung dan mainan bola gantung.',
        'desc'       => 'Cat Tree Scratcher Medium adalah area bermain multifungsi setinggi 80cm untuk kucing kesayangan Anda. Dilengkapi dengan tiang garukan berlapis serat tali rami alami yang kuat untuk menjaga kesehatan cakar kucing. Memiliki platform tidur berlapis kain beludru halus yang sangat nyaman untuk kucing bersantai.',
        'url_key'    => 'cat-tree-scratcher-medium',
        'meta_title' => 'Cat Tree Scratcher Medium | NexMart Pet Shop',
        'meta_desc'  => 'Jual tiang panjatan cat tree ukuran sedang di NexMart. Area panjat dan garukan kuku kucing terbaik dengan bahan tali rami alami yang kokoh.',
    ],
    [
        'sku'        => 'MH-005',
        'name'       => 'Rubber Squeaky Bone Dog Toy',
        'cat_id'     => 36,
        'price'      => 28000,
        'weight'     => 0.15,
        'qty'        => 60,
        'image'      => 'MH-005.png',
        'short_desc' => 'Mainan gigitan anjing berbentuk tulang berbahan karet alami non-toxic. Dilengkapi pluit pembuat suara squeaky yang melatih refleks pendengaran dan keaktifan anjing.',
        'desc'       => 'Rubber Squeaky Bone Dog Toy adalah mainan interaktif berbentuk tulang yang dirancang khusus untuk memuaskan insting mengunyah alami anjing. Terbuat dari karet termoplastik kelas makanan yang sangat lentur, kuat, dan aman bagi gusi anjing. Suara mencicit (squeak) yang keluar saat mainan digigit akan meningkatkan antusiasme bermain anjing secara dramatis.',
        'url_key'    => 'rubber-squeaky-bone-dog-toy',
        'meta_title' => 'Rubber Squeaky Bone Dog Toy | NexMart Pet Shop',
        'meta_desc'  => 'Beli mainan gigitan anjing bentuk tulang bersuara squeaky di NexMart. Bahan karet alami elastis non-toxic untuk kesehatan mulut dan gigi anjing Anda.',
    ],

    // ══ 5. PERAWATAN HEWAN (cat_id: 37) ════════════════════
    [
        'sku'        => 'PH-001',
        'name'       => 'Veterinary Formula Shampoo 500ml',
        'cat_id'     => 37,
        'price'      => 185000,
        'weight'     => 0.5,
        'qty'        => 30,
        'image'      => 'PH-001.png',
        'short_desc' => 'Shampo perawatan medis khusus anjing dan kucing 500ml. Efektif meredakan iritasi kulit gatal, membasmi jamur, bakteri, serta melembutkan kulit hewan peliharaan.',
        'desc'       => 'Veterinary Formula Shampoo adalah shampo obat yang diformulasikan secara ilmiah untuk mengatasi masalah dermatologis pada anjing dan kucing. Mengandung bahan antiseptik dan antijamur aktif untuk membantu menyembuhkan infeksi kulit akibat bakteri, ketombe berlebih, serta kurap jamur. Dilengkapi ekstrak Aloe Vera dan Lanolin untuk mempercepat penyembuhan kulit kering.',
        'url_key'    => 'veterinary-formula-shampoo-500ml',
        'meta_title' => 'Veterinary Formula Shampoo 500ml | NexMart Pet Shop',
        'meta_desc'  => 'Jual Veterinary Formula Shampoo untuk anjing dan kucing gatal jamuran di NexMart. Formula klinis ampuh mengatasi infeksi bakteri kulit hewan.',
    ],
    [
        'sku'        => 'PH-002',
        'name'       => 'Anti Flea Spray Pet 150ml',
        'cat_id'     => 37,
        'price'      => 48000,
        'weight'     => 0.15,
        'qty'        => 70,
        'image'      => 'PH-002.png',
        'short_desc' => 'Spray antikutu anjing dan kucing 150ml. Mengandung formula aktif pembasmi kutu, pinjal, caplak, beserta telur kutu pada tubuh hewan peliharaan Anda.',
        'desc'       => 'Anti Flea Spray Pet 150ml memberikan perlindungan instan terhadap parasit kutu, caplak, dan tungau yang mengganggu kenyamanan anjing atau kucing. Cukup semprotkan secara merata ke seluruh tubuh hewan berlawanan arah bulu, lalu usap lembut hingga meresap. Formula cepat kering ini aman untuk kulit sensitif dan memberikan efek penolak kutu jangka panjang.',
        'url_key'    => 'anti-flea-spray-pet-150ml',
        'meta_title' => 'Anti Flea Spray Pet 150ml | NexMart Pet Shop',
        'meta_desc'  => 'Beli spray pembasmi kutu anjing dan kucing di NexMart. Cara praktis dan aman membasmi kutu hingga ke telur kutunya pada bulu hewan peliharaan.',
    ],
    [
        'sku'        => 'PH-003',
        'name'       => 'Pet Grooming Comb Stainless',
        'cat_id'     => 37,
        'price'      => 35000,
        'weight'     => 0.12,
        'qty'        => 50,
        'image'      => 'PH-003.png',
        'short_desc' => 'Sisir bulu hewan dua sisi dari bahan stainless steel anti-karat. Membantu mengurai bulu menggumpal dan merontokkan bulu mati pada anjing dan kucing Anda.',
        'desc'       => 'Pet Grooming Comb adalah alat perawatan bulu esensial untuk menjaga kerapian penampilan anjing dan kucing berbulu tebal. Menggunakan gerigi baja tahan karat dengan ujung membulat yang aman untuk memijat permukaan kulit hewan tanpa melukai. Sisi gerigi renggang berfungsi mengurai kekusutan rambut, sedangkan sisi gerigi rapat membantu mengangkat helaian bulu mati.',
        'url_key'    => 'pet-grooming-comb-stainless',
        'meta_title' => 'Pet Grooming Comb Stainless | NexMart Pet Shop',
        'meta_desc'  => 'Dapatkan sisir bulu anjing dan kucing stainless steel di NexMart. Ujung sisir membulat aman untuk membersihkan bulu mati dan kusut tanpa iritasi kulit.',
    ],
    [
        'sku'        => 'PH-004',
        'name'       => 'Pet Nail Clipper Safety Guard',
        'cat_id'     => 37,
        'price'      => 29000,
        'weight'     => 0.08,
        'qty'        => 80,
        'image'      => 'PH-004.png',
        'short_desc' => 'Gunting kuku khusus anjing dan kucing dengan mata pisau stainless steel tajam dan pelindung batas potong kuku agar tidak melukai pembuluh darah kuku hewan.',
        'desc'       => 'Pet Nail Clipper adalah alat potong kuku hewan peliharaan yang mengutamakan keamanan dan kepraktisan. Bilah pisau terbuat dari baja stainless steel berkualitas tinggi yang sangat tajam untuk potongan kuku sekali tekan yang rapi. Dilengkapi lempeng pembatas pengaman (safety guard) untuk mencegah memotong kuku terlalu dalam yang dapat melukai pembuluh darah anjing atau kucing.',
        'url_key'    => 'pet-nail-clipper-safety-guard',
        'meta_title' => 'Pet Nail Clipper Safety Guard | NexMart Pet Shop',
        'meta_desc'  => 'Jual gunting kuku hewan peliharaan dengan pembatas pengaman di NexMart. Dapatkan potongan kuku anjing/kucing yang aman tanpa takut terluka atau berdarah.',
    ],
    [
        'sku'        => 'PH-005',
        'name'       => 'Pet Ear Cleaner Solution 100ml',
        'cat_id'     => 37,
        'price'      => 42000,
        'weight'     => 0.13,
        'qty'        => 65,
        'image'      => 'PH-005.png',
        'short_desc' => 'Cairan pembersih telinga anjing dan kucing 100ml. Efektif mengangkat kotoran telinga yang menumpuk, menghilangkan bau telinga, dan mencegah infeksi telinga.',
        'desc'       => 'Pet Ear Cleaner Solution 100ml diformulasikan khusus untuk menjaga kebersihan saluran telinga luar anjing dan kucing. Mengandung zat antiseptik ringan yang melunakkan lilin kotoran telinga (earwax) agar mudah dibersihkan menggunakan kapas lembut. Formula non-irritasi ini membantu mencegah perkembangbiakan tungau telinga (ear mites) dan jamur.',
        'url_key'    => 'pet-ear-cleaner-solution-100ml',
        'meta_title' => 'Pet Ear Cleaner Solution 100ml | NexMart Pet Shop',
        'meta_desc'  => 'Beli cairan pembersih telinga kucing dan anjing di NexMart. Atasi bau telinga dan cegah tungau penyebab infeksi saluran telinga luar hewan peliharaan.',
    ],

    // ══ 6. AKSESORIS HEWAN (cat_id: 38) ════════════════════
    [
        'sku'        => 'AH-001',
        'name'       => 'Kalung Kucing Adjustable Bell',
        'cat_id'     => 38,
        'price'      => 12000,
        'weight'     => 0.03,
        'qty'        => 150,
        'image'      => 'AH-001.png',
        'short_desc' => 'Kalung nilon warna-warni untuk kucing dengan ukuran lingkar leher yang bisa disesuaikan, klip safety buckle, serta lonceng kecil penunjuk posisi kucing Anda.',
        'desc'       => 'Kalung Kucing Adjustable Bell adalah aksesoris wajib bagi kucing peliharaan. Terbuat dari anyaman benang nilon premium yang lembut dan ringan sehingga tidak mengiritasi leher kucing. Dilengkapi pengunci safety buckle yang dapat terlepas otomatis jika kalung tersangkut, mencegah kucing tercekik. Suara gemerincing lonceng kecil memudahkan memantau pergerakan kucing.',
        'url_key'    => 'kalung-kucing-adjustable-bell',
        'meta_title' => 'Kalung Kucing Adjustable Bell | NexMart Pet Shop',
        'meta_desc'  => 'Jual kalung leher kucing nilon dengan lonceng kecil di NexMart. Dilengkapi pengunci pengaman safety buckle untuk menghindari resiko kucing tersangkut.',
    ],
    [
        'sku'        => 'AH-002',
        'name'       => 'Leash Anjing Nylon Premium 1.2m',
        'cat_id'     => 38,
        'price'      => 38000,
        'weight'     => 0.18,
        'qty'        => 80,
        'image'      => 'AH-002.png',
        'short_desc' => 'Tali tuntun (leash) anjing dan kucing berbahan nilon tebal sepanjang 1.2 meter. Dilengkapi pengait logam anti-karat yang dapat berputar 360 derajat mencegah tali terlilit.',
        'desc'       => 'Leash Anjing Nylon Premium 1.2 Meter menawarkan kenyamanan dan kontrol penuh saat mengajak anjing berjalan-jalan. Menggunakan bahan anyaman nilon berlapis ganda yang sangat kuat menahan tarikan kuat dari anjing ras kecil hingga sedang. Pengait kuningan anti-karat dengan putaran 360 derajat memastikan tali tidak melingkar kusut.',
        'url_key'    => 'leash-anjing-nylon-premium',
        'meta_title' => 'Leash Anjing Nylon Premium 1.2m | NexMart Pet Shop',
        'meta_desc'  => 'Beli tali tuntun anjing nilon premium 1.2 meter di NexMart. Pengait putar 360 derajat tahan karat untuk kenyamanan berjalan-jalan bersama anjing Anda.',
    ],
    [
        'sku'        => 'AH-003',
        'name'       => 'Pet Carrier Portable',
        'cat_id'     => 38,
        'price'      => 145000,
        'weight'     => 1.2,
        'qty'        => 25,
        'image'      => 'AH-003.png',
        'short_desc' => 'Tas carrier hewan peliharaan portabel dengan rangka Oxford tahan air. Ventilasi jaring udara di 3 sisi agar hewan tetap nyaman bernapas saat dibawa perjalanan.',
        'desc'       => 'Pet Carrier Portable adalah tas pembawa hewan peliharaan dengan rangka kokoh berbahan Oxford tahan air. Didesain memiliki ventilasi jaring udara di 3 sisi agar hewan tetap nyaman bernafas. Memiliki dimensi yang sesuai untuk dibawa ke klinik hewan, perjalanan, atau transportasi umum. Tas bagian dalam dilapisi bahan anti-slip yang mudah dibersihkan.',
        'url_key'    => 'pet-carrier-portable',
        'meta_title' => 'Pet Carrier Portable | NexMart Pet Shop',
        'meta_desc'  => 'Jual tas carrier hewan peliharaan portabel di NexMart. Ventilasi 3 sisi dengan bahan Oxford tahan air untuk kenyamanan hewan saat perjalanan.',
    ],
    [
        'sku'        => 'AH-004',
        'name'       => 'Mangkok Makan Stainless Pet',
        'cat_id'     => 38,
        'price'      => 25000,
        'weight'     => 0.2,
        'qty'        => 100,
        'image'      => 'AH-004.png',
        'short_desc' => 'Mangkok makan dan minum stainless steel anti-karat untuk anjing dan kucing. Tatakan karet anti-selip untuk mencegah mangkok bergeser saat hewan makan.',
        'desc'       => 'Mangkok Makan Stainless Pet terbuat dari baja tahan karat (stainless steel) food-grade yang higienis, tidak berbau, dan tahan lama. Tatakan karet silikon anti-selip di bagian bawah mangkok berfungsi menangkap sisa makanan atau air yang tumpah agar lantai tetap bersih. Mudah dicuci dan aman untuk mesin cuci piring.',
        'url_key'    => 'mangkok-makan-stainless-pet',
        'meta_title' => 'Mangkok Makan Stainless Pet | NexMart Pet Shop',
        'meta_desc'  => 'Beli mangkok makan stainless steel untuk anjing dan kucing di NexMart. Anti-karat, higienis, dengan tatakan karet anti-selip yang praktis.',
    ],
    [
        'sku'        => 'AH-005',
        'name'       => 'Baju Hewan Motif Casual',
        'cat_id'     => 38,
        'price'      => 55000,
        'weight'     => 0.1,
        'qty'        => 40,
        'image'      => 'AH-005.png',
        'short_desc' => 'Baju kostum hewan peliharaan motif kasual berbahan katun lembut. Tersedia berbagai ukuran (S/M/L) untuk kucing dan anjing kecil, mudah dipakai dan dilepas.',
        'desc'       => 'Baju Hewan Motif Casual terbuat dari bahan katun premium yang lembut dan breathable sehingga nyaman dikenakan sepanjang hari. Desain motif kasual yang lucu dan modern membuat hewan peliharaan Anda tampil menggemaskan. Tersedia dalam berbagai ukuran (S/M/L) untuk menyesuaikan tubuh kucing dan anjing kecil. Mudah dipakai dengan sistem velcro.',
        'url_key'    => 'baju-hewan-motif-casual',
        'meta_title' => 'Baju Hewan Motif Casual | NexMart Pet Shop',
        'meta_desc'  => 'Jual baju kostum hewan peliharaan motif kasual di NexMart. Bahan katun lembut breathable untuk kucing dan anjing kecil, tersedia ukuran S/M/L.',
    ],
];

// ─── FUNGSI BUAT / UPDATE PRODUK ────────────────────────────
function saveProduct($productFactory, $productRepository, $data) {
    $isNew = false;
    try {
        $product = $productRepository->get($data['sku']);
        echo "  🔄  Update: {$data['sku']}\n";
    } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
        $product = $productFactory->create();
        $product->setSku($data['sku']);
        $isNew = true;
        echo "  ✨  Baru: {$data['sku']}\n";
    }

    $product->setName($data['name']);
    $product->setAttributeSetId(4);
    $product->setStatus(\Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED);
    $product->setVisibility(\Magento\Catalog\Model\Product\Visibility::VISIBILITY_BOTH);
    $product->setTypeId(\Magento\Catalog\Model\Product\Type::TYPE_SIMPLE);
    $product->setPrice($data['price']);
    $product->setWeight($data['weight']);
    $product->setDescription($data['desc']);
    $product->setShortDescription($data['short_desc']);
    $product->setCategoryIds([$data['cat_id']]);
    $product->setWebsiteIds([1]);
    $product->setUrlKey($data['url_key']);
    $product->setMetaTitle($data['meta_title']);
    $product->setMetaDescription($data['meta_desc']);

    if ($isNew) {
        $product->setStockData([
            'use_config_manage_stock' => 1,
            'manage_stock'            => 1,
            'is_in_stock'             => 1,
            'qty'                     => $data['qty'],
        ]);
    }

    // Pasang gambar
    if (!empty($data['image'])) {
        $imgPath = BP . '/pub/media/import/' . $data['image'];
        if (file_exists($imgPath)) {
            if (!$isNew) {
                $product->setMediaGalleryEntries([]);
            }
            $product->addImageToMediaGallery(
                $imgPath,
                ['image', 'small_image', 'thumbnail'],
                false,
                false
            );
            echo "     🖼  Gambar: {$data['image']}\n";
        } else {
            echo "     ⚠  Gambar tidak ditemukan: {$imgPath}\n";
        }
    }

    try {
        $productRepository->save($product);
        echo "     ✅ Berhasil — Rp " . number_format($data['price'], 0, ',', '.') . "\n";
        return true;
    } catch (\Exception $e) {
        echo "     ❌ Gagal: " . $e->getMessage() . "\n";
        return false;
    }
}

// ─── JALANKAN ────────────────────────────────────────────────
$categoryLabels = [
    33 => 'Makanan Kucing',
    34 => 'Makanan Anjing',
    35 => 'Snack & Treat Hewan',
    36 => 'Mainan Hewan',
    37 => 'Perawatan Hewan',
    38 => 'Aksesoris Hewan',
];

$ok = 0; $fail = 0;
$currentCat = null;

foreach ($products as $p) {
    if ($p['cat_id'] !== $currentCat) {
        $currentCat = $p['cat_id'];
        $label = $categoryLabels[$currentCat] ?? "Kategori {$currentCat}";
        echo "\n─── {$label} ──────────────────────────────────\n";
    }
    $result = saveProduct($productFactory, $productRepository, $p);
    $result ? $ok++ : $fail++;
}

// ─── Flush Cache ──────────────────────────────────────────────
echo "\n--- Flush Cache...\n";
try {
    $cacheManager = $om->get(\Magento\Framework\App\Cache\Manager::class);
    $cacheManager->flush($cacheManager->getAvailableTypes());
    echo "  ✅ Cache di-flush.\n";
} catch (\Exception $e) {
    echo "  ⚠  " . $e->getMessage() . "\n";
}

echo "\n============================================================\n";
echo "  SELESAI: ✅ {$ok} produk berhasil  |  ❌ {$fail} gagal\n";
echo "  Admin:   http://nexmart.test/admin_a8beyl1/catalog/product/\n";
echo "  Toko:    http://nexmart.test/\n";
echo "============================================================\n\n";
