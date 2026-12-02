<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['order_data'])) {
    echo json_encode(['success' => false, 'message' => 'No active order data in session.']);
    exit;
}

$order_data = $_SESSION['order_data'];
$stmt = $pdo->prepare("SELECT * FROM card_designs WHERE id = ?");
$stmt->execute([$order_data['design_id']]);
$design = $stmt->fetch();

if (!$design) {
    echo json_encode(['success' => false, 'message' => 'Card design not found.']);
    exit;
}

$order_reference = 'PCM_' . strtoupper(uniqid());
$amount = $design['price'];
$is_test = 1; // test mode flag

try {
    $stmt = $pdo->prepare("INSERT INTO orders (order_reference, card_id, customer_name, mobile_number, photograph, amount, gateway_type, payment_status, order_status, is_test) VALUES (?, ?, ?, ?, ?, ?, 'razorpay', 'pending', 'pending', ?)");
    $stmt->execute([
        $order_reference,
        $design['id'],
        $order_data['full_name'],
        $order_data['mobile_number'],
        $order_data['photograph'],
        $amount,
        $is_test
    ]);

    $_SESSION['order_reference'] = $order_reference;

    // Return mock Razorpay order ID for integration
    echo json_encode([
        'success' => true,
        'order_reference' => $order_reference,
        'razorpay_order_id' => 'order_' . uniqid(),
        'amount' => intval($amount * 100) // in paise
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
