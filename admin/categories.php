<?php
require_once __DIR__ . '/includes/header.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        
        $image_path = handle_file_upload('image', __DIR__ . '/../storage/uploads/categories');
        
        if (!empty($name)) {
            $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $description, $image_path]);
            $success = 'Category added successfully!';
        } else {
            $error = 'Category name is required.';
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Category deleted successfully!';
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY display_order ASC")->fetchAll();
?>

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-black text-gray-900">Category Management</h1>
        <p class="text-gray-500 text-sm">Add and manage political card categories.</p>
    </div>
</div>

<?php if($success): ?>
    <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-2xl font-bold"><?= $success ?></div>
<?php endif; ?>
<?php if($error): ?>
    <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-2xl font-bold"><?= $error ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Add Category Form -->
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 h-fit">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Add New Category</h3>
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="action" value="add">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Category Name</label>
                <input type="text" name="name" required placeholder="e.g. AAP" class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="2" placeholder="Category subtitle" class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium"></textarea>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Category Image / Icon</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm bg-gray-50">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3.5 rounded-xl shadow transition">
                Add Category
            </button>
        </form>
    </div>

    <!-- Category List Table -->
    <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-xl font-bold text-gray-900">Existing Categories</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                        <th class="py-4 px-6">Name</th>
                        <th class="py-4 px-6">Slug</th>
                        <th class="py-4 px-6">Description</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm font-medium text-gray-700">
                    <?php foreach($categories as $cat): ?>
                        <tr>
                            <td class="py-4 px-6 font-bold text-gray-900"><?= $cat['name'] ?></td>
                            <td class="py-4 px-6 text-indigo-600"><?= $cat['slug'] ?></td>
                            <td class="py-4 px-6 text-gray-500"><?= $cat['description'] ?></td>
                            <td class="py-4 px-6 text-right">
                                <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-bold">Delete</button>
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
