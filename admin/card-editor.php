<?php
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare("SELECT * FROM card_designs WHERE id = ?");
$stmt->execute([$id]);
$design = $stmt->fetch();

if (!$design) {
    header('Location: cards.php');
    exit;
}

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $config = [
        'photo_x' => floatval($_POST['photo_x'] ?? 35),
        'photo_y' => floatval($_POST['photo_y'] ?? 25),
        'photo_w' => floatval($_POST['photo_w'] ?? 30),
        'photo_h' => floatval($_POST['photo_h'] ?? 30),
        'name_x' => floatval($_POST['name_x'] ?? 35),
        'name_y' => floatval($_POST['name_y'] ?? 65),
    ];
    
    $config_json = json_encode($config);
    $stmt = $pdo->prepare("UPDATE card_designs SET editor_config = ? WHERE id = ?");
    $stmt->execute([$config_json, $id]);
    $success = 'Editor configuration saved successfully!';
    
    // Refresh design
    $stmt = $pdo->prepare("SELECT * FROM card_designs WHERE id = ?");
    $stmt->execute([$id]);
    $design = $stmt->fetch();
}

$current_config = !empty($design['editor_config']) ? json_decode($design['editor_config'], true) : [
    'photo_x' => 35, 'photo_y' => 25, 'photo_w' => 30, 'photo_h' => 30, 'name_x' => 35, 'name_y' => 65
];
?>

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-black text-gray-900">Visual Card Editor</h1>
        <p class="text-gray-500 text-sm">Configure photograph and name overlay positions for: <strong><?= $design['title'] ?></strong></p>
    </div>
    <a href="cards.php" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-xl font-bold text-sm">← Back to Cards</a>
</div>

<?php if($success): ?>
    <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-2xl font-bold"><?= $success ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Config Form -->
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 h-fit">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Position Settings (%)</h3>
        <form action="" method="POST" class="space-y-4">
            <h4 class="font-bold text-sm text-indigo-600">Photograph Box</h4>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">X Position (%)</label>
                    <input type="number" step="0.1" name="photo_x" id="inp_photo_x" value="<?= $current_config['photo_x'] ?>" class="w-full px-3 py-2 rounded-xl border text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Y Position (%)</label>
                    <input type="number" step="0.1" name="photo_y" id="inp_photo_y" value="<?= $current_config['photo_y'] ?>" class="w-full px-3 py-2 rounded-xl border text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Width (%)</label>
                    <input type="number" step="0.1" name="photo_w" id="inp_photo_w" value="<?= $current_config['photo_w'] ?>" class="w-full px-3 py-2 rounded-xl border text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Height (%)</label>
                    <input type="number" step="0.1" name="photo_h" id="inp_photo_h" value="<?= $current_config['photo_h'] ?>" class="w-full px-3 py-2 rounded-xl border text-sm font-medium">
                </div>
            </div>

            <h4 class="font-bold text-sm text-indigo-600 pt-2">Name Text Box</h4>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">X Position (%)</label>
                    <input type="number" step="0.1" name="name_x" id="inp_name_x" value="<?= $current_config['name_x'] ?>" class="w-full px-3 py-2 rounded-xl border text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Y Position (%)</label>
                    <input type="number" step="0.1" name="name_y" id="inp_name_y" value="<?= $current_config['name_y'] ?>" class="w-full px-3 py-2 rounded-xl border text-sm font-medium">
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3 rounded-xl shadow transition mt-4">
                Save Editor Configuration
            </button>
        </form>
    </div>

    <!-- Live Preview Canvas -->
    <div class="lg:col-span-2 bg-white rounded-3xl p-8 shadow-sm border border-gray-100 flex flex-col items-center">
        <h3 class="text-xl font-bold text-gray-900 mb-4 self-start">Live Interactive Preview</h3>
        <div class="relative w-full max-w-md aspect-[4/3] bg-gray-900 rounded-2xl overflow-hidden shadow-2xl border-4 border-gray-200">
            <img id="bgImage" src="../<?= $design['background_image'] ?>" class="absolute inset-0 w-full h-full object-cover">
            <!-- Simulated Photo Box -->
            <div id="photoBox" class="absolute border-2 border-dashed border-indigo-400 bg-indigo-500/20 flex items-center justify-center text-xs font-bold text-white shadow" style="left: <?= $current_config['photo_x'] ?>%; top: <?= $current_config['photo_y'] ?>%; width: <?= $current_config['photo_w'] ?>%; height: <?= $current_config['photo_h'] ?>%;">
                📷 Photo
            </div>
            <!-- Simulated Name Box -->
            <div id="nameBox" class="absolute border border-indigo-600 bg-indigo-900 text-white px-2 py-1 rounded text-xs font-bold shadow" style="left: <?= $current_config['name_x'] ?>%; top: <?= $current_config['name_y'] ?>%;">
                Aaris Ahmed
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-4 text-center">Update values in the left form and save to calibrate final PHP GD card generation.</p>
    </div>
</div>

<script>
    // Live update preview on input change
    ['photo_x', 'photo_y', 'photo_w', 'photo_h'].forEach(id => {
        document.getElementById('inp_' + id).addEventListener('input', (e) => {
            const val = e.target.value + '%';
            if (id === 'photo_x') document.getElementById('photoBox').style.left = val;
            if (id === 'photo_y') document.getElementById('photoBox').style.top = val;
            if (id === 'photo_w') document.getElementById('photoBox').style.width = val;
            if (id === 'photo_h') document.getElementById('photoBox').style.height = val;
        });
    });

    ['name_x', 'name_y'].forEach(id => {
        document.getElementById('inp_' + id).addEventListener('input', (e) => {
            const val = e.target.value + '%';
            if (id === 'name_x') document.getElementById('nameBox').style.left = val;
            if (id === 'name_y') document.getElementById('nameBox').style.top = val;
        });
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
