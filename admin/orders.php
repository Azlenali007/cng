<?php
require_once __DIR__ . '/includes/header.php';

$orders = $pdo->query("SELECT o.*, c.title as card_title FROM orders o JOIN card_designs c ON o.card_id = c.id ORDER BY o.id DESC")->fetchAll();
?>

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-black text-gray-900">Orders & Customer Records</h1>
        <p class="text-gray-500 text-sm">View all customer submissions, photos, and payment statuses.</p>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                    <th class="py-4 px-6">Order Ref</th>
                    <th class="py-4 px-6">Customer Name</th>
                    <th class="py-4 px-6">Mobile</th>
                    <th class="py-4 px-6">Photo</th>
                    <th class="py-4 px-6">Card</th>
                    <th class="py-4 px-6">Amount</th>
                    <th class="py-4 px-6">Gateway</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-right">Download</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm font-medium text-gray-700">
                <?php if(empty($orders)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-8 text-gray-400">No orders found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($orders as $ord): ?>
                        <tr>
                            <td class="py-4 px-6 font-bold text-indigo-600"><?= $ord['order_reference'] ?></td>
                            <td class="py-4 px-6 text-gray-900"><?= htmlspecialchars($ord['customer_name']) ?></td>
                            <td class="py-4 px-6"><?= htmlspecialchars($ord['mobile_number']) ?></td>
                            <td class="py-4 px-6">
                                <a href="../<?= $ord['photograph'] ?>" target="_blank">
                                    <img src="../<?= $ord['photograph'] ?>" alt="Photo" class="w-10 h-10 object-cover rounded-lg shadow border">
                                </a>
                            </td>
                            <td class="py-4 px-6"><?= $ord['card_title'] ?></td>
                            <td class="py-4 px-6 font-bold">₹<?= number_format($ord['amount'], 2) ?></td>
                            <td class="py-4 px-6 uppercase text-xs font-bold text-indigo-700"><?= $ord['gateway_type'] ?></td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 rounded-full text-xs font-bold <?= $ord['payment_status'] === 'success' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                                    <?= ucfirst($ord['payment_status']) ?>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <?php if($ord['download_token']): ?>
                                    <a href="../download.php?token=<?= $ord['download_token'] ?>&action=file" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow">Download Card</a>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400">Not Paid</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
