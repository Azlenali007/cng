<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$current_lang = get_current_language();
$token = isset($_GET['token']) ? trim($_GET['token']) : '';

$stmt = $pdo->prepare("SELECT * FROM orders WHERE download_token = ? AND payment_status = 'success'");
$stmt->execute([$token]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

$file_path = __DIR__ . '/' . $order['payment_id'];
$download_ready = file_exists($file_path);

// Handle direct download trigger
if (isset($_GET['action']) && $_GET['action'] === 'file' && $download_ready) {
    header('Content-Description: File Transfer');
    header('Content-Type: image/png');
    header('Content-Disposition: attachment; filename="Political_Card_' . $order['order_reference'] . '.png"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));
    readfile($file_path);
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Your Political Card - Political Card Maker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col justify-between">

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="index.php" class="w-12 h-12 bg-indigo-900 rounded-xl flex items-center justify-center text-white font-bold text-2xl shadow-lg">✒️</a>
                <div>
                    <a href="index.php" class="text-2xl font-extrabold text-indigo-900 tracking-tight">Political Card Maker</a>
                    <p class="text-xs text-gray-500 font-medium">Card Download</p>
                </div>
            </div>
            <a href="index.php" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-4 py-2 rounded-xl font-semibold transition">🏠 Home</a>
        </div>
    </header>

    <main class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 my-16 flex-grow w-full text-center">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 p-8 sm:p-12">
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-4xl mb-6 shadow-inner">
                🎉
            </div>
            <h1 class="text-3xl font-black text-gray-900 mb-2">Payment Successful!</h1>
            <p class="text-gray-500 text-sm mb-8">Your personalized political card has been successfully generated in high definition PNG format.</p>

            <?php if ($download_ready): ?>
                <div class="mb-8 p-4 bg-gray-50 rounded-2xl border border-gray-200 inline-block shadow-inner">
                    <img src="<?= $order['payment_id'] ?>" alt="Generated Political Card" class="max-w-xs sm:max-sm h-auto rounded-xl shadow-lg mx-auto">
                </div>

                <div class="space-y-4">
                    <a href="download.php?token=<?= $token ?>&action=file" class="w-full block bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-4 rounded-2xl shadow-xl transition text-lg flex items-center justify-center gap-2">
                        ⬇️ <?= t('download_hd') ?>
                    </a>
                    <a href="index.php" class="w-full block bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 rounded-xl transition">
                        Create Another Card
                    </a>
                </div>
            <?php else: ?>
                <div class="p-4 bg-amber-50 text-amber-800 rounded-2xl font-medium">
                    Card file is preparing. Please refresh in a moment.
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-gray-900 text-white py-6 text-center text-xs text-gray-500">
        &copy; <?= date('Y') ?> Political Card Maker. Independent Platform.
    </footer>
</body>
</html>
