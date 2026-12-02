<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$current_lang = get_current_language();
$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ? AND status = 1");
$stmt->execute([$category_id]);
$category = $stmt->fetch();

if (!$category) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM card_designs WHERE category_id = ? AND status = 1 ORDER BY id DESC");
$stmt->execute([$category_id]);
$designs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><= $category['name'] ?> Cards - Political Card Maker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col justify-between">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="index.php" class="w-12 h-12 bg-indigo-900 rounded-xl flex items-center justify-center text-white font-bold text-2xl shadow-lg">✒️</a>
                <div>
                    <a href="index.php" class="text-2xl font-extrabold text-indigo-900 tracking-tight">Political Card Maker</a>
                    <p class="text-xs text-gray-500 font-medium"><?= $category['name'] ?> Gallery</p>
                </div>
            </div>
            <a href="index.php" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-xl font-semibold transition">← Back to Home</a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-10 flex-grow w-full">
        <div class="bg-gradient-to-r from-indigo-900 to-indigo-700 rounded-3xl p-8 text-white shadow-xl mb-10 flex flex-col sm:flex-row items-center justify-between">
            <div>
                <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-bold uppercase">Category Gallery</span>
                <h1 class="text-3xl sm:text-4xl font-black mt-2"><?= $category['name'] ?> Designs</h1>
                <p class="text-indigo-200 mt-1"><?= $category['description'] ?></p>
            </div>
        </div>

        <?php if(empty($designs)): ?>
            <div class="bg-white rounded-2xl p-16 text-center shadow-sm">
                <p class="text-gray-500 text-lg">No card designs found in this category yet.</p>
                <a href="index.php" class="mt-4 inline-block bg-indigo-600 text-white font-bold px-6 py-2.5 rounded-xl">Return Home</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($designs as $design): ?>
                    <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition border border-gray-100 flex flex-col justify-between">
                        <div class="relative aspect-[4/3] bg-gray-100 overflow-hidden">
                            <img src="<?= $design['background_image'] ?>" alt="<?= $design['title'] ?>" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-xl text-gray-900 mb-2"><?= $design['title'] ?></h3>
                            <p class="text-sm text-gray-500 mb-6">Personalize with your photo and name.</p>
                            <a href="preview.php?id=<?= $design['id'] ?>" class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow transition">
                                Select Design & Continue
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="bg-gray-900 text-white py-6 text-center text-xs text-gray-500">
        &copy; <?= date('Y') ?> Political Card Maker. Independent Platform.
    </footer>
</body>
</html>
