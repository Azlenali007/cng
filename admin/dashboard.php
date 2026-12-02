<?php
require_once __DIR__ . '/includes/header.php';

// Fetch real database statistics
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$completed_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'completed'")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(amount) FROM orders WHERE payment_status = 'success'")->fetchColumn() ?: 0;
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_cards = $pdo->query("SELECT COUNT(*) FROM card_designs")->fetchColumn();

// Recent orders
$stmt = $pdo->query("SELECT o.*, c.title as card_title FROM orders o JOIN card_designs c ON o.card_id = c.id ORDER BY o.id DESC LIMIT 5");
$recent_orders = $stmt->fetchAll();
?>

<div class="mb-8">
    <h1 class="text-3xl font-black text-gray-900">Dashboard Overview</h1>
    <p class="text-gray-500 text-sm">Real-time statistics from MySQL database records.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Orders</p>
            <h3 class="text-3xl font-black text-gray-900 mt-1"><?= $total_orders ?></h3>
        </div>
        <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl font-bold">🛒</div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Completed Orders</p>
            <h3 class="text-3xl font-black text-emerald-600 mt-1"><?= $completed_orders ?></h3>
        </div>
        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl font-bold">✅</div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Revenue</p>
            <h3 class="text-3xl font-black text-indigo-600 mt-1">₹<?= number_format($total_revenue, 2) ?></h3>
        </div>
        <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-2xl font-bold">💰</div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Card Designs</p>
            <h3 class="text-3xl font-black text-purple-600 mt-1"><?= $total_cards ?></h3>
        </div>
        <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-2xl font-bold">🎨</div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 sm:p-8 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-extrabold text-xl text-gray-900">Recent Customer Orders</h3>
        <a href="orders.php" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">View All Orders →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                    <th class="py-4 px-6">Order Ref</th>
                    <th class="py-4 px-6">Customer Name</th>
                    <th class="py-4 px-6">Mobile</th>
                    <th class="py-4 px-6">Card Design</th>
                    <th class="py-4 px-6">Amount</th>
                    <th class="py-4 px-6">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm font-medium text-gray-700">
                <?php if(empty($recent_orders)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-400">No orders placed yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($recent_orders as $ord): ?>
                        <tr>
                            <td class="py-4 px-6 font-bold text-indigo-600"><?= $ord['order_reference'] ?></td>
                            <td class="py-4 px-6 text-gray-900"><?= htmlspecialchars($ord['customer_name']) ?></td>
                            <td class="py-4 px-6"><?= htmlspecialchars($ord['mobile_number']) ?></td>
                            <td class="py-4 px-6"><?= $ord['card_title'] ?></td>
                            <td class="py-4 px-6 font-bold">₹<?= number_format($ord['amount'], 2) ?></td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 rounded-full text-xs font-bold <?= $ord['order_status'] === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                                    <?= ucfirst($ord['order_status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
