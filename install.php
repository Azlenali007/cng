<?php
/**
 * Website Installer for cPanel / MySQL
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim($_POST['db_host'] ?? 'localhost');
    $name = trim($_POST['db_name'] ?? '');
    $user = trim($_POST['db_user'] ?? '');
    $pass = $_POST['db_pass'] ?? '';
    
    $action = $_POST['action'] ?? 'install';
    
    try {
        // Test connection without dbname first
        $test_pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        
        if ($action === 'test') {
            $success = 'Database connection test successful!';
        } else {
            // Create database if not exists
            $test_pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            
            // Connect to specific database
            $pdo = new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
            
            // Create MySQL tables
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS admins (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(100) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    name VARCHAR(150) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS categories (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(150) NOT NULL,
                    slug VARCHAR(150) UNIQUE NOT NULL,
                    image VARCHAR(255),
                    description TEXT,
                    status TINYINT DEFAULT 1,
                    display_order INT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS card_designs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    category_id INT NOT NULL,
                    title VARCHAR(255) NOT NULL,
                    background_image VARCHAR(255) NOT NULL,
                    price DECIMAL(10,2) NOT NULL DEFAULT 99.00,
                    status TINYINT DEFAULT 1,
                    is_popular TINYINT DEFAULT 0,
                    editor_config TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS orders (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    order_reference VARCHAR(100) UNIQUE NOT NULL,
                    card_id INT NOT NULL,
                    customer_name VARCHAR(150) NOT NULL,
                    mobile_number VARCHAR(20) NOT NULL,
                    photograph VARCHAR(255) NOT NULL,
                    amount DECIMAL(10,2) NOT NULL,
                    gateway_type VARCHAR(50) NOT NULL,
                    payment_status VARCHAR(50) DEFAULT 'pending',
                    payment_id VARCHAR(255),
                    order_status VARCHAR(50) DEFAULT 'pending',
                    download_token VARCHAR(100) UNIQUE,
                    is_test TINYINT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (card_id) REFERENCES card_designs(id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS payment_settings (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    gateway_name VARCHAR(50) UNIQUE NOT NULL,
                    is_enabled TINYINT DEFAULT 0,
                    is_test_mode TINYINT DEFAULT 1,
                    api_key VARCHAR(255),
                    api_secret VARCHAR(255),
                    webhook_secret VARCHAR(255),
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

                CREATE TABLE IF NOT EXISTS language_settings (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    lang_code VARCHAR(10) UNIQUE NOT NULL,
                    lang_name VARCHAR(50) NOT NULL,
                    is_default TINYINT DEFAULT 0,
                    is_active TINYINT DEFAULT 1
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
            
            // Seed admin
            $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
            if ($stmt->fetchColumn() == 0) {
                $default_pass = password_hash('admin123', PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO admins (username, password, name) VALUES ('admin', ?, 'Administrator')");
                $stmt->execute([$default_pass]);
            }
            
            // Seed payment gateways
            $stmt = $pdo->query("SELECT COUNT(*) FROM payment_settings");
            if ($stmt->fetchColumn() == 0) {
                $pdo->exec("
                    INSERT INTO payment_settings (gateway_name, is_enabled, is_test_mode, api_key, api_secret) VALUES ('razorpay', 1, 1, 'rzp_test_samplekey123', 'sample_secret_abc');
                    INSERT INTO payment_settings (gateway_name, is_enabled, is_test_mode) VALUES ('testing', 1, 1);
                ");
            }
            
            // Seed categories
            $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
            if ($stmt->fetchColumn() == 0) {
                $pdo->exec("
                    INSERT INTO categories (name, slug, description, display_order, status) VALUES ('BJP', 'bjp', 'भारतीय जनता पार्टी कार्ड डिज़ाइन', 1, 1);
                    INSERT INTO categories (name, slug, description, display_order, status) VALUES ('Congress', 'congress', 'भारतीय राष्ट्रीय कांग्रेस कार्ड डिज़ाइन', 2, 1);
                    INSERT INTO categories (name, slug, description, display_order, status) VALUES ('Other', 'other', 'अन्य राजनीतिक दल और समर्थक कार्ड डिज़ाइन', 3, 1);
                ");
            }

            // Save config.php securely
            $config_content = "<?php\n" .
                "define('DB_HOST', '" . addslashes($host) . "');\n" .
                "define('DB_NAME', '" . addslashes($name) . "');\n" .
                "define('DB_USER', '" . addslashes($user) . "');\n" .
                "define('DB_PASS', '" . addslashes($pass) . "');\n" .
                "define('DB_CHARSET', 'utf8mb4');\n";
            file_put_contents(__DIR__ . '/includes/config.php', $config_content);
            
            $success = 'Installation successful! Database tables created and admin account configured (Username: admin, Password: admin123). <a href="index.php" class="underline font-bold">Go to Homepage →</a>';
        }
    } catch (PDOException $e) {
        $error = 'Database Error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Installer - Political Card Maker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-900 text-gray-800 min-h-screen flex items-center justify-center px-4 py-12">
    <div class="max-w-xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden p-8 sm:p-10">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-indigo-900 text-white rounded-2xl flex items-center justify-center text-3xl mx-auto shadow-lg mb-4">
                ⚙️
            </div>
            <h1 class="text-2xl font-black text-gray-900">MySQL Setup Installer</h1>
            <p class="text-gray-500 text-sm mt-1">Enter your MySQL database credentials for cPanel / Linux hosting.</p>
        </div>

        <?php if($error): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl font-medium">
                <?= $error ?>
            </div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl font-medium">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">MySQL Host</label>
                <input type="text" name="db_host" value="<?= htmlspecialchars($_POST['db_host'] ?? 'localhost') ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">MySQL Database Name</label>
                <input type="text" name="db_name" value="<?= htmlspecialchars($_POST['db_name'] ?? 'political_card_db') ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">MySQL Username</label>
                <input type="text" name="db_user" value="<?= htmlspecialchars($_POST['db_user'] ?? 'root') ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">MySQL Password</label>
                <input type="password" name="db_pass" value="<?= htmlspecialchars($_POST['db_pass'] ?? '') ?>" placeholder="Leave blank if none" class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-600 font-medium">
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" name="action" value="test" class="w-1/2 bg-gray-100 hover:bg-gray-200 text-gray-800 font-extrabold py-3.5 rounded-xl shadow transition">
                    Test Connection
                </button>
                <button type="submit" name="action" value="install" class="w-1/2 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3.5 rounded-xl shadow transition">
                    Run Installation →
                </button>
            </div>
        </form>
    </div>
</body>
</html>
