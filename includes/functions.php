<?php
/**
 * Core Functions & Translations
 */

function get_current_language() {
    if (isset($_GET['lang'])) {
        $_SESSION['lang'] = $_GET['lang'] === 'en' ? 'en' : 'hi';
    }
    if (!isset($_SESSION['lang'])) {
        $_SESSION['lang'] = 'hi'; // Hindi default per requirements
    }
    return $_SESSION['lang'];
}

function t($key) {
    $lang = get_current_language();
    
    $translations = [
        'hi' => [
            'site_title' => 'Political Card Maker',
            'site_subtitle' => 'अपनी पसंद की पार्टी का कार्ड बनाएं',
            'home' => 'होम',
            'bjp' => 'BJP',
            'congress' => 'Congress',
            'other' => 'Other',
            'support' => 'सहायता',
            'admin_login' => 'Admin Login',
            'hero_title' => 'अपनी फोटो के साथ राजनीतिक कार्ड बनाएं!',
            'hero_desc' => 'BJP, Congress और अन्य पार्टियों के शानदार डिज़ाइन में अपना कस्टम कार्ड तैयार करें और डाउनलोड करें।',
            'start_now' => 'अब शुरू करें',
            'select_category' => 'कार्ड की श्रेणी चुनें',
            'view_all' => 'सभी देखें',
            'popular_designs' => 'लोकप्रिय कार्ड डिज़ाइन',
            'view_all_designs' => 'सभी डिज़ाइन देखें',
            'secure_payment' => '100% Secure Payment',
            'instant_download' => 'Instant Download After Payment',
            'support_247' => '24x7 Support हमेशा आपके साथ',
            'whatsapp_help' => 'Need Help? WhatsApp पर संपर्क करें',
            'footer_disclaimer' => 'यह एक स्वतंत्र तृतीय-पक्ष कार्ड निर्माण मंच है। यह किसी भी राजनीतिक दल की आधिकारिक वेबसाइट नहीं है।',
            'full_name' => 'पूरा नाम (Full Name)',
            'mobile_number' => 'मोबाइल नंबर (Mobile Number)',
            'upload_photo' => 'अपनी फोटो अपलोड करें (Photograph)',
            'preview_card' => 'कार्ड का पूर्वावलोकन (Preview)',
            'continue_payment' => 'भुगतान के लिए आगे बढ़ें (Continue)',
            'order_summary' => 'ऑर्डर सारांश (Order Summary)',
            'pay_now' => 'अभी भुगतान करें (Pay Now)',
            'test_gateway_notice' => 'टेस्ट गेटवे: आप बिना असली पैसों के भुगतान का परीक्षण कर सकते हैं।',
            'download_hd' => 'HD PNG डाउनलोड करें',
            'dashboard' => 'डैशबोर्ड',
            'categories' => 'श्रेणियाँ (Categories)',
            'card_designs' => 'कार्ड डिज़ाइन (Card Designs)',
            'card_editor' => 'कार्ड एडिटर (Card Editor)',
            'orders' => 'ऑर्डर सूची (Orders)',
            'payments' => 'पेमेंट गेटवे (Payments)',
            'languages' => 'भाषाएँ (Languages)',
            'settings' => 'सेटिंग्स (Settings)',
            'logout' => 'लॉग आउट (Logout)'
        ],
        'en' => [
            'site_title' => 'Political Card Maker',
            'site_subtitle' => 'Create your political cards instantly',
            'home' => 'Home',
            'bjp' => 'BJP',
            'congress' => 'Congress',
            'other' => 'Other',
            'support' => 'Support',
            'admin_login' => 'Admin Login',
            'hero_title' => 'Create Political Cards with Your Photo!',
            'hero_desc' => 'Create and download your custom political cards in stunning BJP, Congress and other party designs.',
            'start_now' => 'Start Now',
            'select_category' => 'Select Card Category',
            'view_all' => 'View All',
            'popular_designs' => 'Popular Card Designs',
            'view_all_designs' => 'View All Designs',
            'secure_payment' => '100% Secure Payment',
            'instant_download' => 'Instant Download After Payment',
            'support_247' => '24x7 Support Available',
            'whatsapp_help' => 'Need Help? Contact on WhatsApp',
            'footer_disclaimer' => 'This is an independent third-party card creation platform. Not an official website of any political party.',
            'full_name' => 'Full Name',
            'mobile_number' => 'Mobile Number',
            'upload_photo' => 'Upload Photograph',
            'preview_card' => 'Card Preview',
            'continue_payment' => 'Continue to Payment',
            'order_summary' => 'Order Summary',
            'pay_now' => 'Pay Now',
            'test_gateway_notice' => 'Test Gateway: You can test the payment flow without real money.',
            'download_hd' => 'Download HD PNG',
            'dashboard' => 'Dashboard',
            'categories' => 'Categories',
            'card_designs' => 'Card Designs',
            'card_editor' => 'Card Editor',
            'orders' => 'Orders',
            'payments' => 'Payment Gateways',
            'languages' => 'Languages',
            'settings' => 'Settings',
            'logout' => 'Logout'
        ]
    ];
    
    return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}

function handle_file_upload($file_key, $target_dir) {
    if (!isset($_FILES[$file_key]) || $_FILES[$file_key]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $file = $_FILES[$file_key];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    
    if (!in_array($ext, $allowed)) {
        return false;
    }
    
    $filename = uniqid('img_') . '.' . $ext;
    $target_path = $target_dir . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        return 'storage/uploads/' . basename($target_dir) . '/' . $filename;
    }
    
    return false;
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
