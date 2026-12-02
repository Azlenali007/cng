<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Admin Sidebar matching Reference Theme -->
<aside class="w-64 bg-indigo-900 text-white flex-shrink-0 hidden md:flex flex-col justify-between shadow-2xl">
    <div>
        <div class="h-20 flex items-center px-6 border-b border-indigo-800">
            <span class="text-2xl mr-3">✒️</span>
            <div>
                <h1 class="font-extrabold text-base tracking-tight leading-tight">Admin Portal</h1>
                <p class="text-xs text-indigo-300 font-medium">Political Card Maker</p>
            </div>
        </div>
        <nav class="p-4 space-y-1.5 font-bold text-sm">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition <?= $current_page === 'dashboard.php' ? 'bg-indigo-700 text-white shadow-lg' : 'text-indigo-200 hover:bg-indigo-800' ?>">
                📊 Dashboard
            </a>
            <a href="categories.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition <?= $current_page === 'categories.php' ? 'bg-indigo-700 text-white shadow-lg' : 'text-indigo-200 hover:bg-indigo-800' ?>">
                📂 Categories
            </a>
            <a href="cards.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition <?= $current_page === 'cards.php' || $current_page === 'card-editor.php' ? 'bg-indigo-700 text-white shadow-lg' : 'text-indigo-200 hover:bg-indigo-800' ?>">
                🎨 Card Designs & Editor
            </a>
            <a href="orders.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition <?= $current_page === 'orders.php' ? 'bg-indigo-700 text-white shadow-lg' : 'text-indigo-200 hover:bg-indigo-800' ?>">
                🛒 Orders & Downloads
            </a>
            <a href="payments.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition <?= $current_page === 'payments.php' ? 'bg-indigo-700 text-white shadow-lg' : 'text-indigo-200 hover:bg-indigo-800' ?>">
                💳 Payment Gateways
            </a>
            <a href="settings.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition <?= $current_page === 'settings.php' ? 'bg-indigo-700 text-white shadow-lg' : 'text-indigo-200 hover:bg-indigo-800' ?>">
                ⚙️ Settings
            </a>
        </nav>
    </div>
    <div class="p-4 border-t border-indigo-800">
        <a href="logout.php" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-red-300 hover:bg-red-600/20 hover:text-red-200 transition font-bold text-sm">
            🚪 Logout
        </a>
    </div>
</aside>
