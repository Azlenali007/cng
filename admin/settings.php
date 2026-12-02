<?php
require_once __DIR__ . '/includes/header.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_name = sanitize($_POST['admin_name'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    
    if (!empty($admin_name)) {
        $stmt = $pdo->prepare("UPDATE admins SET name = ? WHERE username = ?");
        $stmt->execute([$admin_name, $_SESSION['admin_username']]);
        $_SESSION['admin_name'] = $admin_name;
        $success = 'Profile updated successfully!';
    }
    
    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
        $stmt->execute([$hashed, $_SESSION['admin_username']]);
        $success = 'Password updated successfully!';
    }
}

$stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->execute([$_SESSION['admin_username']]);
$admin = $stmt->fetch();
?>

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-black text-gray-900">Admin Settings & Profile</h1>
        <p class="text-gray-500 text-sm">Manage admin account details and password.</p>
    </div>
</div>

<?php if($success): ?>
    <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-2xl font-bold"><?= $success ?></div>
<?php endif; ?>

<div class="max-w-xl bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
    <form action="" method="POST" class="space-y-5">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Admin Username</label>
            <input type="text" value="<?= htmlspecialchars($admin['username']) ?>" disabled class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 font-medium">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Display Name</label>
            <input type="text" name="admin_name" value="<?= htmlspecialchars($admin['name']) ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">New Password (Leave blank to keep current)</label>
            <input type="password" name="new_password" placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium">
        </div>

        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3.5 rounded-xl shadow transition">
            Update Profile & Password
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
