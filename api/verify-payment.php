<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$is_json = strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false;
$input = $is_json ? json_decode(file_get_contents('php://input'), true) : $_POST;

$gateway = $input['gateway'] ?? 'testing';
$order_ref = $input['internal_order_ref'] ?? ($_SESSION['order_reference'] ?? null);

if (!$order_ref && $gateway === 'testing' && isset($_SESSION['order_data'])) {
    // Create test order directly
    $order_data = $_SESSION['order_data'];
    $stmt = $pdo->prepare("SELECT * FROM card_designs WHERE id = ?");
    $stmt->execute([$order_data['design_id']]);
    $design = $stmt->fetch();
    
    $order_ref = 'TEST_' . strtoupper(uniqid());
    $stmt = $pdo->prepare("INSERT INTO orders (order_reference, card_id, customer_name, mobile_number, photograph, amount, gateway_type, payment_status, order_status, is_test) VALUES (?, ?, ?, ?, ?, ?, 'testing', 'success', 'completed', 1)");
    $stmt->execute([
        $order_ref,
        $design['id'],
        $order_data['full_name'],
        $order_data['mobile_number'],
        $order_data['photograph'],
        $design['price']
    ]);
}

// Fetch order
$stmt = $pdo->prepare("SELECT o.*, c.background_image, c.editor_config FROM orders o JOIN card_designs c ON o.card_id = c.id WHERE o.order_reference = ?");
$stmt->execute([$order_ref]);
$order = $stmt->fetch();

if (!$order) {
    if ($is_json) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Order not found.']);
    } else {
        header('Location: ../index.php');
    }
    exit;
}

// Generate secure download token
$download_token = md5($order_ref . uniqid() . time());

// Update order status to success & completed
$stmt = $pdo->prepare("UPDATE orders SET payment_status = 'success', order_status = 'completed', download_token = ? WHERE order_reference = ?");
$stmt->execute([$download_token, $order_ref]);

// Generate HD PNG card using PHP GD library
$bg_path = __DIR__ . '/../' . $order['background_image'];
$photo_path = __DIR__ . '/../' . $order['photograph'];
$output_filename = 'card_' . $order['order_reference'] . '.png';
$output_path = __DIR__ . '/../storage/uploads/generated/' . $output_filename;

// Load background image
$bg_info = @getimagesize($bg_path);
if ($bg_info) {
    $bg_mime = $bg_info['mime'];
    if ($bg_mime === 'image/jpeg') {
        $bg_img = @imagecreatefromjpeg($bg_path);
    } elseif ($bg_mime === 'image/png') {
        $bg_img = @imagecreatefrompng($bg_path);
    } elseif ($bg_mime === 'image/webp') {
        $bg_img = @imagecreatefromwebp($bg_path);
    } else {
        $bg_img = null;
    }
}

if (!$bg_img) {
    // Create fallback canvas if background fails
    $bg_img = imagecreatetruecolor(800, 1000);
    $white = imagecolorallocate($bg_img, 255, 255, 255);
    imagefill($bg_img, 0, 0, $white);
}

$width = imagesx($bg_img);
$height = imagesy($bg_img);

// Load user photograph
$photo_info = @getimagesize($photo_path);
if ($photo_info) {
    $photo_mime = $photo_info['mime'];
    if ($photo_mime === 'image/jpeg') {
        $photo_img = @imagecreatefromjpeg($photo_path);
    } elseif ($photo_mime === 'image/png') {
        $photo_img = @imagecreatefrompng($photo_path);
    } elseif ($photo_mime === 'image/webp') {
        $photo_img = @imagecreatefromwebp($photo_path);
    } else {
        $photo_img = null;
    }

    if ($photo_img) {
        $p_w = imagesx($photo_img);
        $p_h = imagesy($photo_img);

        // Default photo placement (center upper area or from editor config)
        $dest_x = intval($width * 0.35);
        $dest_y = intval($height * 0.25);
        $dest_w = intval($width * 0.30);
        $dest_h = intval($height * 0.30);

        // If editor config exists, parse custom coordinates
        if (!empty($order['editor_config'])) {
            $config = json_decode($order['editor_config'], true);
            if (isset($config['photo_x'])) {
                $dest_x = intval(($config['photo_x'] / 100) * $width);
                $dest_y = intval(($config['photo_y'] / 100) * $height);
                $dest_w = intval(($config['photo_w'] / 100) * $width);
                $dest_h = intval(($config['photo_h'] / 100) * $height);
            }
        }

        imagecopyresampled($bg_img, $photo_img, $dest_x, $dest_y, 0, 0, $dest_w, $dest_h, $p_w, $p_h);
        imagedestroy($photo_img);
    }
}

// Draw user name text
$black = imagecolorallocate($bg_img, 20, 20, 20);
$font_size = 5; // Built-in GD font size (1-5) or true type if available
$name_x = intval($width * 0.35);
$name_y = intval($height * 0.65);

if (!empty($order['editor_config'])) {
    $config = json_decode($order['editor_config'], true);
    if (isset($config['name_x'])) {
        $name_x = intval(($config['name_x'] / 100) * $width);
        $name_y = intval(($config['name_y'] / 100) * $height);
    }
}

imagestring($bg_img, 5, $name_x, $name_y, $order['customer_name'], $black);

// Save generated HD PNG
imagepng($bg_img, $output_path);
imagedestroy($bg_img);

// Save generated file path in database
$stmt = $pdo->prepare("UPDATE orders SET payment_id = ? WHERE order_reference = ?");
$stmt->execute(['storage/uploads/generated/' . $output_filename, $order_ref]);

if ($is_json) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'download_token' => $download_token
    ]);
} else {
    header('Location: ../download.php?token=' . $download_token);
    exit;
}
