<?php
require_once __DIR__ . '/includes/header.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gateway = $_POST['gateway'] ?? '';
    $is_enabled = isset($_POST['is_enabled']) ? 1 : 0;
    $is_test_mode = isset($_POST['is_test_mode']) ? 1 : 0;
    $api_key = sanitize($_POST['api_key'] ?? '');
    $api_secret = sanitize($_POST['api_secret'] ?? '');
    
    $stmt = $pdo->prepare("UPDATE payment_settings SET is_enabled = ?, is_test_mode = ?, api_key = ?, api_secret = ?, updated_at = CURRENT_TIMESTAMP WHERE gateway_name = ?");
    $stmt->execute([$is_enabled, $is_test_mode, $api_key, $api_secret, $gateway]);
    $success = 'Payment gateway settings updated successfully!';
}

$stmt = $pdo->query("SELECT * FROM payment_settings");
$gateways = [];
while ($row = $stmt->fetch()) {
    $gateways[$row['gateway_name']] = $row;
}
?>

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-black text-gray-900">Payment Gateways Management</h1>
        <p class="text-gray-500 text-sm">Configure Real Razorpay and Internal Testing Gateway independently.</p>
    </div>
</div>

<?php if($success): ?>
    <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-2xl font-bold"><?= $success ?></div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Razorpay Gateway Settings -->
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-xl font-bold text-gray-900">Gateway 1: Real Razorpay</h3>
                <p class="text-xs text-gray-500">Accept live payments securely via Razorpay.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold <?= ($gateways['razorpay']['is_enabled'] ?? 0) == 1 ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' ?>">
                <?= ($gateways['razorpay']['is_enabled'] ?? 0) == 1 ? 'Enabled' : 'Disabled' ?>
            </span>
        </div>

        <form action="" method="POST" class="space-y-4">
            <input type="hidden" name="gateway" value="razorpay">
            
            <div class="flex items-center space-x-3">
                <input type="checkbox" name="is_enabled" id="rzp_enabled" value="1" <?= ($gateways['razorpay']['is_enabled'] ?? 0) == 1 ? 'checked' : '' ?> class="w-5 h-5 accent-indigo-600 rounded">
                <label for="rzp_enabled" class="font-bold text-sm text-gray-800">Enable Razorpay Gateway</label>
            </div>

            <div class="flex items-center space-x-3">
                <input type="checkbox" name="is_test_mode" id="rzp_test" value="1" <?= ($gateways['razorpay']['is_test_mode'] ?? 1) == 1 ? 'checked' : '' ?> class="w-5 h-5 accent-indigo-600 rounded">
                <label for="rzp_test" class="font-bold text-sm text-gray-800">Test Mode (Sandbox)</label>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Razorpay Key ID</label>
                <input type="text" name="api_key" value="<?= htmlspecialchars($gateways['razorpay']['api_key'] ?? '') ?>" placeholder="rzp_test_..." class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium text-sm">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Razorpay Key Secret</label>
                <input type="password" name="api_secret" value="<?= htmlspecialchars($gateways['razorpay']['api_secret'] ?? '') ?>" placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium text-sm">
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3.5 rounded-xl shadow transition">
                Save Razorpay Settings
            </button>
        </form>
    </div>

    <!-- Internal Testing Gateway Settings -->
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-xl font-bold text-gray-900">Gateway 2: Internal Testing Gateway</h3>
                <p class="text-xs text-gray-500">Test order flow and HD card generation without real money.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold <?= ($gateways['testing']['is_enabled'] ?? 0) == 1 ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' ?>">
                <?= ($gateways['testing']['is_enabled'] ?? 0) == 1 ? 'Enabled' : 'Disabled' ?>
            </span>
        </div>

        <form action="" method="POST" class="space-y-4">
            <input type="hidden" name="gateway" value="testing">
            
            <div class="flex items-center space-x-3">
                <input type="checkbox" name="is_enabled" id="test_enabled" value="1" <?= ($gateways['testing']['is_enabled'] ?? 0) == 1 ? 'checked' : '' ?> class="w-5 h-5 accent-emerald-600 rounded">
                <label for="test_enabled" class="font-bold text-sm text-gray-800">Enable Internal Testing Gateway</label>
            </div>

            <div class="p-4 bg-emerald-50 rounded-2xl text-xs text-emerald-800 font-medium space-y-1">
                <p><strong>ℹ️ Independent Operation:</strong> When enabled, customers can instantly test card generation and simulated success without external API keys.</p>
                <p>Test orders are automatically marked as test transactions and excluded from real revenue reports.</p>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-3.5 rounded-xl shadow transition">
                Save Testing Gateway Settings
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
