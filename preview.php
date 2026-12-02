<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$current_lang = get_current_language();
$design_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT c.*, cat.name as category_name FROM card_designs c JOIN categories cat ON c.category_id = cat.id WHERE c.id = ? AND c.status = 1");
$stmt->execute([$design_id]);
$design = $stmt->fetch();

if (!$design) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $mobile_number = sanitize($_POST['mobile_number'] ?? '');
    
    if (empty($full_name) || empty($mobile_number)) {
        $error = 'Please enter both Full Name and Mobile Number.';
    } elseif (!isset($_FILES['photograph']) || $_FILES['photograph']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please upload your photograph.';
    } else {
        $photo_path = handle_file_upload('photograph', __DIR__ . '/storage/uploads/photos');
        if ($photo_path === false) {
            $error = 'Invalid image format. Please upload JPG, PNG or WEBP.';
        } else {
            // Save details in session and redirect to checkout
            $_SESSION['order_data'] = [
                'design_id' => $design_id,
                'full_name' => $full_name,
                'mobile_number' => $mobile_number,
                'photograph' => $photo_path
            ];
            header('Location: checkout.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personalize Card - Political Card Maker</title>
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
                    <p class="text-xs text-gray-500 font-medium">Personalization Step</p>
                </div>
            </div>
            <a href="category.php?id=<?= $design['category_id'] ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-xl font-semibold transition">← Back</a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 my-12 flex-grow w-full">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-gray-100">
            <!-- Card Template Preview -->
            <div class="p-8 bg-indigo-900 text-white flex flex-col justify-between items-center text-center">
                <div>
                    <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-bold uppercase"><?= $design['category_name'] ?></span>
                    <h2 class="text-2xl font-black mt-3"><?= $design['title'] ?></h2>
                    <p class="text-indigo-200 text-sm mt-1">Your photo and name will be professionally placed on this design.</p>
                </div>
                <div class="my-6 w-full max-w-xs rounded-2xl overflow-hidden shadow-2xl border-4 border-white/20">
                    <img src="<?= $design['background_image'] ?>" alt="<?= $design['title'] ?>" class="w-full h-auto object-cover">
                </div>
                <p class="text-xs text-indigo-300">🔒 High Resolution HD PNG Output Guaranteed</p>
            </div>

            <!-- User Input Form -->
            <div class="p-8 sm:p-10 flex flex-col justify-center">
                <h3 class="text-2xl font-extrabold text-gray-900 mb-2">Enter Your Details</h3>
                <p class="text-gray-500 text-sm mb-6">Please fill in your information to generate your custom card.</p>

                <?php if($error): ?>
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl font-medium">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1"><?= t('full_name') ?></label>
                        <input type="text" name="full_name" required placeholder="e.g. Aaris Ahmed" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none transition font-medium">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1"><?= t('mobile_number') ?></label>
                        <input type="tel" name="mobile_number" required placeholder="e.g. 9876543210" value="<?= htmlspecialchars($_POST['mobile_number'] ?? '') ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none transition font-medium">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1"><?= t('upload_photo') ?></label>
                        <input type="file" name="photograph" accept="image/*" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none transition text-sm bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700">
                        <p class="text-xs text-gray-400 mt-1">Upload a clear passport photo or portrait (JPG/PNG).</p>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3.5 rounded-xl shadow-lg transition transform hover:-translate-y-0.5">
                        <?= t('continue_payment') ?> →
                    </button>
                </form>
            </div>
        </div>
    </main>

    <footer class="bg-gray-900 text-white py-6 text-center text-xs text-gray-500">
        &copy; <?= date('Y') ?> Political Card Maker. Independent Platform.
    </footer>
</body>
</html>
