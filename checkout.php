<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$current_lang = get_current_language();

if (!isset($_SESSION['order_data'])) {
    header('Location: index.php');
    exit;
}

$order_data = $_SESSION['order_data'];
$stmt = $pdo->prepare("SELECT c.*, cat.name as category_name FROM card_designs c JOIN categories cat ON c.category_id = cat.id WHERE c.id = ?");
$stmt->execute([$order_data['design_id']]);
$design = $stmt->fetch();

if (!$design) {
    header('Location: index.php');
    exit;
}

// Fetch payment gateway settings
$stmt = $pdo->query("SELECT * FROM payment_settings");
$gateways = [];
while ($row = $stmt->fetch()) {
    $gateways[$row['gateway_name']] = $row;
}

$razorpay_enabled = ($gateways['razorpay']['is_enabled'] ?? 0) == 1;
$testing_enabled = ($gateways['testing']['is_enabled'] ?? 0) == 1;
$razorpay_key = $gateways['razorpay']['api_key'] ?? '';
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><= t('order_summary') ?> - Political Card Maker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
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
                    <p class="text-xs text-gray-500 font-medium"><?= t('order_summary') ?></p>
                </div>
            </div>
            <a href="preview.php?id=<?= $design['id'] ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-xl font-semibold transition">← Edit Details</a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 my-12 flex-grow w-full">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 p-8 sm:p-12">
            <div class="text-center pb-8 border-b border-gray-100">
                <span class="bg-indigo-50 text-indigo-600 px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider">Order Summary</span>
                <h1 class="text-3xl font-black text-gray-900 mt-3"><?= $design['title'] ?></h1>
                <p class="text-gray-500 text-sm mt-1"><?= $design['category_name'] ?> Template</p>
            </div>

            <div class="py-6 space-y-4">
                <div class="flex justify-between items-center py-3 border-b border-gray-100 font-medium">
                    <span class="text-gray-600">Customer Name</span>
                    <span class="text-gray-900 font-bold"><?= htmlspecialchars($order_data['full_name']) ?></span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-gray-100 font-medium">
                    <span class="text-gray-600">Mobile Number</span>
                    <span class="text-gray-900 font-bold"><?= htmlspecialchars($order_data['mobile_number']) ?></span>
                </div>
                <div class="flex justify-between items-center py-3 border-b border-gray-100 font-medium">
                    <span class="text-gray-600">Photograph</span>
                    <div class="w-12 h-12 rounded-xl overflow-hidden shadow border border-gray-200">
                        <img src="<?= $order_data['photograph'] ?>" alt="Photo" class="w-full h-full object-cover">
                    </div>
                </div>
                <div class="flex justify-between items-center py-4 bg-indigo-50 px-6 rounded-2xl">
                    <span class="text-lg font-bold text-indigo-900">Total Payable Amount</span>
                    <span class="text-2xl font-black text-indigo-600">₹<?= number_format($design['price'], 2) ?></span>
                </div>
            </div>

            <div class="mt-8 space-y-4">
                <?php if ($razorpay_enabled): ?>
                    <button id="rzp-button" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-4 rounded-2xl shadow-lg transition flex items-center justify-center gap-2 text-lg">
                        💳 Pay with Razorpay (₹<?= $design['price'] ?>)
                    </button>
                <?php endif; ?>

                <?php if ($testing_enabled): ?>
                    <form action="api/verify-payment.php" method="POST">
                        <input type="hidden" name="gateway" value="testing">
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-4 rounded-2xl shadow-lg transition flex items-center justify-center gap-2 text-lg">
                            🧪 Internal Testing Gateway (Simulate Success)
                        </button>
                    </form>
                    <p class="text-xs text-center text-gray-400 mt-2"><?= t('test_gateway_notice') ?></p>
                <?php endif; ?>

                <?php if (!$razorpay_enabled && !$testing_enabled): ?>
                    <div class="p-4 bg-amber-50 text-amber-800 rounded-2xl text-center font-medium">
                        Payment gateways are currently disabled by administrator. Please contact support.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="bg-gray-900 text-white py-6 text-center text-xs text-gray-500">
        &copy; <?= date('Y') ?> Political Card Maker. Independent Platform.
    </footer>

    <?php if ($razorpay_enabled): ?>
    <script>
        document.getElementById('rzp-button').onclick = async function(e) {
            // Create order via API first
            try {
                const response = await fetch('api/create-order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ gateway: 'razorpay' })
                });
                const data = await response.json();
                
                if (!data.success) {
                    alert('Error creating order: ' + data.message);
                    return;
                }

                var options = {
                    "key": "<?= $razorpay_key ?>",
                    "amount": data.amount,
                    "currency": "INR",
                    "name": "Political Card Maker",
                    "description": "Card Design Purchase",
                    "order_id": data.razorpay_order_id,
                    "handler": function (response){
                        // Verify on server
                        fetch('api/verify-payment.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                gateway: 'razorpay',
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_signature: response.razorpay_signature,
                                internal_order_ref: data.order_reference
                            })
                        }).then(res => res.json()).then(verifyData => {
                            if (verifyData.success) {
                                window.location.href = 'download.php?token=' + verifyData.download_token;
                            } else {
                                alert('Payment verification failed: ' + verifyData.message);
                            }
                        });
                    },
                    "prefill": {
                        "name": "<?= addslashes($order_data['full_name']) ?>",
                        "contact": "<?= addslashes($order_data['mobile_number']) ?>"
                    },
                    "theme": {
                        "color": "#4f46e5"
                    }
                };
                var rzp = new Razorpay(options);
                rzp.open();
            } catch (err) {
                console.error(err);
                alert('An error occurred during checkout.');
            }
        }
    </script>
    <?php endif; ?>

</body>
</html>
