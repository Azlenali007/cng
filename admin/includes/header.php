<?php
require_once __DIR__ . '/../../includes/auth.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Political Card Maker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="flex-grow flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="bg-white h-20 shadow-sm flex items-center justify-between px-6 sm:px-10 z-10">
            <div class="flex items-center space-x-3">
                <h2 class="text-xl sm:text-2xl font-black text-gray-900">Admin Control Panel</h2>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm font-bold text-gray-700">👤 <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                <a href="../index.php" target="_blank" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-4 py-2 rounded-xl text-sm font-bold transition">View Site ↗</a>
                <a href="logout.php" class="bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-xl text-sm font-bold transition">Logout</a>
            </div>
        </header>

        <main class="p-6 sm:p-10 flex-grow overflow-y-auto">
