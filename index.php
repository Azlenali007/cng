<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$current_lang = get_current_language();

// Fetch categories
$stmt = $pdo->query("SELECT * FROM categories WHERE status = 1 ORDER BY display_order ASC");
$categories = $stmt->fetchAll();

// Fetch popular card designs
$stmt = $pdo->query("SELECT c.*, cat.name as category_name FROM card_designs c JOIN categories cat ON c.category_id = cat.id WHERE c.status = 1 LIMIT 8");
$designs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><= t('site_title') ?> - <?= t('site_subtitle') ?></title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col justify-between">

    <!-- Top Navigation Bar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-indigo-900 rounded-xl flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                    ✒️
                </div>
                <div>
                    <a href="index.php" class="text-2xl font-extrabold text-indigo-900 tracking-tight">Political Card Maker</a>
                    <p class="text-xs text-gray-500 font-medium"><?= t('site_subtitle') ?></p>
                </div>
            </div>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center space-x-6 font-semibold text-gray-700">
                <a href="index.php" class="text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1.5 bg-indigo-50 px-3 py-1.5 rounded-lg">🏠 <?= t('home') ?></a>
                <?php foreach($categories as $cat): ?>
                    <a href="category.php?id=<?= $cat['id'] ?>" class="hover:text-indigo-600 transition"><?= $cat['name'] ?></a>
                <?php endforeach; ?>
                <a href="#support" class="hover:text-indigo-600 transition flex items-center gap-1">❓ <?= t('support') ?></a>
            </nav>

            <div class="flex items-center space-x-4">
                <!-- Language Switcher -->
                <div class="bg-gray-100 p-1 rounded-xl flex text-sm font-bold">
                    <a href="?lang=hi" class="px-3 py-1.5 rounded-lg transition <?= $current_lang === 'hi' ? 'bg-indigo-600 text-white shadow' : 'text-gray-600 hover:text-black' ?>">हिंदी</a>
                    <a href="?lang=en" class="px-3 py-1.5 rounded-lg transition <?= $current_lang === 'en' ? 'bg-indigo-600 text-white shadow' : 'text-gray-600 hover:text-black' ?>">ENG</a>
                </div>

                <a href="admin/login.php" class="hidden sm:flex items-center gap-2 bg-indigo-900 hover:bg-indigo-800 text-white px-4 py-2.5 rounded-xl font-semibold shadow transition">
                    🔒 <?= t('admin_login') ?>
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section matching Reference Image -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-orange-500 via-amber-500 to-indigo-900 text-white shadow-2xl p-8 sm:p-14 flex flex-col lg:flex-row items-center justify-between">
            <div class="lg:w-7/12 z-10 space-y-6">
                <span class="bg-white/20 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">🌟 100% Customizable Political Templates</span>
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black leading-tight tracking-tight drop-shadow-md">
                    <?= t('hero_title') ?>
                </h1>
                <p class="text-lg sm:text-xl text-white/90 font-medium max-w-2xl leading-relaxed">
                    <?= t('hero_desc') ?>
                </p>
                <div class="pt-2">
                    <a href="#categories" class="inline-flex items-center gap-3 bg-white text-indigo-900 hover:bg-indigo-50 font-extrabold text-lg px-8 py-4 rounded-2xl shadow-xl transition transform hover:-translate-y-0.5">
                        🚀 <?= t('start_now') ?>
                        <span class="text-xl">→</span>
                    </a>
                </div>
            </div>

            <!-- Hero Graphic Banner -->
            <div class="lg:w-5/12 mt-8 lg:mt-0 z-10 flex justify-center">
                <div class="relative w-full max-w-md bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 shadow-2xl">
                    <img src="public/assets/aistudio/76D8F9AB-3129-408D-84AA-A728F5B3AD01_d7dda52b.png" alt="Political Card Maker Preview" class="rounded-xl shadow-lg object-cover w-full h-64 sm:h-72">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-14 w-full">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 border-l-4 border-orange-500 pl-4">
                📂 <?= t('select_category') ?>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach($categories as $index => $cat): 
                $bg_colors = ['from-orange-500 to-amber-600', 'from-sky-500 to-indigo-600', 'from-purple-600 to-pink-600'];
                $gradient = $bg_colors[$index % count($bg_colors)];
            ?>
                <a href="category.php?id=<?= $cat['id'] ?>" class="group relative rounded-3xl overflow-hidden shadow-lg bg-gradient-to-br <?= $gradient ?> p-8 text-white transform transition hover:-translate-y-1 hover:shadow-2xl flex flex-col justify-between h-56">
                    <div class="z-10">
                        <span class="bg-black/20 backdrop-blur-sm text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full">Category</span>
                        <h3 class="text-3xl font-black mt-3 group-hover:scale-105 transition transform origin-left"><?= $cat['name'] ?></h3>
                        <p class="text-white/80 text-sm mt-1"><?= $cat['description'] ?></p>
                    </div>
                    <div class="z-10 flex items-center justify-between mt-6">
                        <span class="text-sm font-bold underline">Explore Designs</span>
                        <div class="w-10 h-10 rounded-full bg-white text-gray-900 flex items-center justify-center font-bold shadow group-hover:bg-indigo-900 group-hover:text-white transition">
                            →
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Popular Designs Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-14 w-full">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 border-l-4 border-indigo-600 pl-4">
                🔥 <?= t('popular_designs') ?>
            </h2>
        </div>

        <?php if(empty($designs)): ?>
            <div class="bg-white rounded-2xl p-12 text-center shadow-sm">
                <p class="text-gray-500 text-lg">No card designs available yet. Please check back soon or add designs from admin panel.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach($designs as $design): ?>
                    <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition flex flex-col justify-between border border-gray-100">
                        <div class="relative aspect-[4/3] bg-gray-100 overflow-hidden">
                            <img src="<?= $design['background_image'] ?>" alt="<?= $design['title'] ?>" class="w-full h-full object-cover group-hover:scale-105 transition">
                            <span class="absolute top-3 left-3 bg-indigo-900 text-white text-xs font-bold px-2.5 py-1 rounded-lg shadow"><?= $design['category_name'] ?></span>
                        </div>
                        <div class="p-5 flex flex-col flex-grow justify-between">
                            <div>
                                <h3 class="font-bold text-lg text-gray-900 mb-1"><?= $design['title'] ?></h3>
                                <p class="text-xs text-gray-500">Customizable with your name & photo</p>
                            </div>
                            <div class="mt-5">
                                <a href="preview.php?id=<?= $design['id'] ?>" class="w-full block text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl shadow transition">
                                    Select Design
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Trust Badges Footer Bar matching Reference Image -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-12 w-full">
        <div class="bg-indigo-50 border border-indigo-100 rounded-3xl p-8 grid grid-cols-1 md:grid-cols-3 gap-8 shadow-sm">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-indigo-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-md flex-shrink-0">
                    🛡️
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 text-lg"><?= t('secure_payment') ?></h4>
                    <p class="text-sm text-gray-600">Razorpay & Verified Gateway support</p>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-amber-500 text-white rounded-2xl flex items-center justify-center text-2xl shadow-md flex-shrink-0">
                    ⚡
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 text-lg"><?= t('instant_download') ?></h4>
                    <p class="text-sm text-gray-600">High-resolution HD PNG generation</p>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-emerald-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-md flex-shrink-0">
                    💬
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 text-lg"><?= t('support_247') ?></h4>
                    <p class="text-sm text-gray-600"><?= t('whatsapp_help') ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="support" class="bg-gray-900 text-white pt-12 pb-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-gray-800">
                <div>
                    <h3 class="text-xl font-bold mb-3 flex items-center gap-2">✒️ Political Card Maker</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        <?= t('footer_disclaimer') ?>
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-3">Quick Links</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="index.php" class="hover:text-white transition">Home</a></li>
                        <?php foreach($categories as $cat): ?>
                            <li><a href="category.php?id=<?= $cat['id'] ?>" class="hover:text-white transition"><?= $cat['name'] ?> Cards</a></li>
                        <?php endforeach; ?>
                        <li><a href="admin/login.php" class="hover:text-white transition">Admin Portal</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-3">Contact Support</h4>
                    <p class="text-sm text-gray-400 mb-2">WhatsApp Support: +91 98765 43210</p>
                    <p class="text-sm text-gray-400">Email: support@politicalcardmaker.in</p>
                </div>
            </div>
            <div class="pt-6 text-center text-xs text-gray-500">
                &copy; <?= date('Y') ?> Political Card Maker. All rights reserved. Independent Platform.
            </div>
        </div>
    </footer>

</body>
</html>
