<?php
/**
 * Database Connection & Core Setup (PDO SQLite/MySQL)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_file = __DIR__ . '/../storage/database.sqlite';
$db_dir = dirname($db_file);
if (!file_exists($db_dir)) {
    mkdir($db_dir, 0777, true);
}

$uploads_dir = __DIR__ . '/../storage/uploads';
if (!file_exists($uploads_dir)) {
    mkdir($uploads_dir . '/categories', 0777, true);
    mkdir($uploads_dir . '/cards', 0777, true);
    mkdir($uploads_dir . '/photos', 0777, true);
    mkdir($uploads_dir . '/generated', 0777, true);
}

try {
    $pdo = new PDO('sqlite:' . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Initialize tables if not exist
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            name TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT UNIQUE NOT NULL,
            image TEXT,
            description TEXT,
            status INTEGER DEFAULT 1,
            display_order INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS card_designs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category_id INTEGER NOT NULL,
            title TEXT NOT NULL,
            background_image TEXT NOT NULL,
            price REAL NOT NULL DEFAULT 99.00,
            status INTEGER DEFAULT 1,
            is_popular INTEGER DEFAULT 0,
            editor_config TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id)
        );

        CREATE TABLE IF NOT EXISTS orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_reference TEXT UNIQUE NOT NULL,
            card_id INTEGER NOT NULL,
            customer_name TEXT NOT NULL,
            mobile_number TEXT NOT NULL,
            photograph TEXT NOT NULL,
            amount REAL NOT NULL,
            gateway_type TEXT NOT NULL, -- 'razorpay' or 'testing'
            payment_status TEXT DEFAULT 'pending', -- 'pending', 'success', 'failed'
            payment_id TEXT,
            order_status TEXT DEFAULT 'pending', -- 'pending', 'completed', 'failed'
            download_token TEXT UNIQUE,
            is_test INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (card_id) REFERENCES card_designs(id)
        );

        CREATE TABLE IF NOT EXISTS payment_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            gateway_name TEXT UNIQUE NOT NULL,
            is_enabled INTEGER DEFAULT 0,
            is_test_mode INTEGER DEFAULT 1,
            api_key TEXT,
            api_secret TEXT,
            webhook_secret TEXT,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS website_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            setting_key TEXT UNIQUE NOT NULL,
            setting_value TEXT
        );

        CREATE TABLE IF NOT EXISTS language_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            lang_code TEXT UNIQUE NOT NULL,
            lang_name TEXT NOT NULL,
            is_default INTEGER DEFAULT 0,
            is_active INTEGER DEFAULT 1
        );
    ");

    // Seed default admin if not exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
    if ($stmt->fetchColumn() == 0) {
        $default_pass = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admins (username, password, name) VALUES (?, ?, ?)");
        $stmt->execute(['admin', $default_pass, 'Administrator']);
    }

    // Seed default language settings if not exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM language_settings");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("
            INSERT INTO language_settings (lang_code, lang_name, is_default, is_active) VALUES ('hi', 'हिंदी (Hindi)', 1, 1);
            INSERT INTO language_settings (lang_code, lang_name, is_default, is_active) VALUES ('en', 'English', 0, 1);
        ");
    }

    // Seed payment gateways if not exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM payment_settings");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("
            INSERT INTO payment_settings (gateway_name, is_enabled, is_test_mode, api_key, api_secret) VALUES ('razorpay', 1, 1, 'rzp_test_samplekey123', 'sample_secret_abc');
            INSERT INTO payment_settings (gateway_name, is_enabled, is_test_mode) VALUES ('testing', 1, 1);
        ");
    }

    // Seed default categories if not exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("
            INSERT INTO categories (name, slug, description, display_order, status) VALUES ('BJP', 'bjp', 'भारतीय जनता पार्टी कार्ड डिज़ाइन', 1, 1);
            INSERT INTO categories (name, slug, description, display_order, status) VALUES ('Congress', 'congress', 'भारतीय राष्ट्रीय कांग्रेस कार्ड डिज़ाइन', 2, 1);
            INSERT INTO categories (name, slug, description, display_order, status) VALUES ('Other', 'other', 'अन्य राजनीतिक दल और समर्थक कार्ड डिज़ाइन', 3, 1);
        ");
    }

} catch (PDOException $e) {
    die("Database Connection Error: " . $e.getMessage());
}
