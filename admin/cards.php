<?php
require_once __DIR__ . '/includes/header.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $category_id = intval($_POST['category_id'] ?? 0);
        $title = sanitize($_POST['title'] ?? '');
        $price = floatval($_POST['price'] ?? 99.00);
        
        $bg_path = handle_file_upload('background_image', __DIR__ . '/../storage/uploads/cards');
        
        if (!empty($title) && $bg_path) {
            $stmt = $pdo->prepare("INSERT INTO card_designs (category_id, title, background_image, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$category_id, $title, $bg_path, $price]);
            $success = 'Card design added successfully!';
        } else {
            $error = 'Please provide a title and upload a background image.';
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM card_designs WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Card design deleted successfully!';
    }
}

$categories = $pdo->query("SELECT * FROM categories WHERE status = 1")->fetchAll();
$designs = $pdo->query("SELECT c.*, cat.name as category_name FROM card_designs c JOIN categories cat ON c.category_id = cat.id ORDER BY c.id DESC")->fetchAll();
?>

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-black text-gray-900">Card Designs & Editor Management</h1>
        <p class="text-gray-500 text-sm">Upload card backgrounds, set individual prices, and configure editor elements.</p>
    </div>
</div>

<?php if($success): ?>
    <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-2xl font-bold"><?= $success ?></div>
<?php endif; ?>
<?php if($error): ?>
    <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-2xl font-bold"><?= $error ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
    <!-- Add Card Form -->
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 h-fit">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Add New Card Design</h3>
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Select Category</label>
                <select name="category_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium bg-white">
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Card Title</label>
                <input type="text" name="title" required placeholder="e.g. BJP Leader Banner" class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Price (₹)</label>
                <input type="number" step="0.01" name="price" value="99.00" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Background Image</label>
                <input type="file" name="background_image" accept="image/*" required class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm bg-gray-50">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3.5 rounded-xl shadow transition">
                Upload & Add Card
            </button>
        </form>
    </div>

    <!-- Cards Table -->
    <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-xl font-bold text-gray-900">All Card Designs</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                        <th class="py-4 px-6">Preview</th>
                        <th class="py-4 px-6">Title</th>
                        <th class="py-4 px-6">Category</th>
                        <th class="py-4 px-6">Price</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm font-medium text-gray-700">
                    <?php foreach($designs as $des): ?>
                        <tr>
                            <td class="py-4 px-6">
                                <img src="../<?= $des['background_image'] ?>" alt="Thumb" class="w-16 h-12 object-cover rounded-lg shadow border">
                            </td>
                            <td class="py-4 px-6 font-bold text-gray-900"><?= $des['title'] ?></td>
                            <td class="py-4 px-6 text-indigo-600"><?= $des['category_name'] ?></td>
                            <td class="py-4 px-6 font-bold">₹<?= number_format($des['price'], 2) ?></td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="card-editor.php?id=<?= $des['id'] ?>" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-3 py-1.5 rounded-lg font-bold text-xs">Visual Editor</a>
                                <form action="" method="POST" onsubmit="return confirm('Delete this card design?');" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $des['id'] ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold text-xs">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
