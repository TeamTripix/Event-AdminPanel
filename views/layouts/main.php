<?php
use App\Helpers\Auth;
Auth::requireLogin();
$user = Auth::user();

// Current path for active state
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel' ?></title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');
        body { font-family: 'Roboto', sans-serif; }
        h1, h2, h3 { font-family: 'Roboto', sans-serif; }
        :root {
            --rose-gold: #B76E79;
            --rose-light: #D4A5A5;
            --rose-bg: #FFF8F6;
            --rose-accent: #E8D5D1;
        }
        /* Prevent layout shift from scrollbar */
        html {
            overflow-y: scroll;
            scrollbar-gutter: stable;
        }
        /* Ensure sidebar stays fixed width */
        .admin-sidebar {
            width: 16rem; /* 256px - w-64 */
            flex-shrink: 0;
        }
    </style>
</head>
<body class="bg-[#FFF8F6] text-gray-800 min-h-screen flex">
    
    <!-- Sidebar -->
    <aside class="admin-sidebar bg-gradient-to-b from-white to-[#FFF8F6] border-r border-[#E8D5D1] flex flex-col fixed h-full shadow-lg">
        <div class="p-6 border-b border-[#E8D5D1]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] flex items-center justify-center shadow-md">
                    <span class="text-white font-bold text-xl">I</span>
                </div>
                <div>
                    <h1 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-[#B76E79] to-[#D4A5A5]">IGC Shows</h1>
                    <p class="text-xs text-gray-500">Admin Panel</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="/admin/dashboard" class="flex items-center px-4 py-3 rounded-lg transition-colors <?= $currentPath === '/admin/dashboard' || $currentPath === '/admin' ? 'bg-gradient-to-r from-[#B76E79]/10 to-[#D4A5A5]/10 text-[#B76E79] border border-[#E8D5D1]' : 'text-gray-700 hover:bg-[#FFF8F6] hover:text-[#B76E79]' ?>">
                <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>
                Dashboard
            </a>
            <a href="/admin/events" class="flex items-center px-4 py-3 rounded-lg transition-colors <?= strpos($currentPath, '/admin/events') === 0 ? 'bg-gradient-to-r from-[#B76E79]/10 to-[#D4A5A5]/10 text-[#B76E79] border border-[#E8D5D1]' : 'text-gray-700 hover:bg-[#FFF8F6] hover:text-[#B76E79]' ?>">
                <i data-lucide="calendar" class="w-5 h-5 mr-3"></i>
                Events
            </a>
            <?php if (Auth::isAdmin()): ?>
            <a href="/admin/users" class="flex items-center px-4 py-3 rounded-lg transition-colors <?= strpos($currentPath, '/admin/users') === 0 ? 'bg-gradient-to-r from-[#B76E79]/10 to-[#D4A5A5]/10 text-[#B76E79] border border-[#E8D5D1]' : 'text-gray-700 hover:bg-[#FFF8F6] hover:text-[#B76E79]' ?>">
                <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                Users
            </a>
            <?php endif; ?>
            <a href="/admin/terms" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:text-[#B76E79] hover:bg-[#FFF8F6] rounded-lg transition-all <?= strpos($currentPath, '/admin/terms') === 0 ? 'bg-gradient-to-r from-[#B76E79]/10 to-[#D4A5A5]/10 text-[#B76E79] border border-[#E8D5D1]' : '' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Terms Library
            </a>
            <a href="/admin/liabilities" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:text-[#B76E79] hover:bg-[#FFF8F6] rounded-lg transition-all <?= strpos($currentPath, '/admin/liabilities') === 0 ? 'bg-gradient-to-r from-[#B76E79]/10 to-[#D4A5A5]/10 text-[#B76E79] border border-[#E8D5D1]' : '' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Liabilities
            </a>
            <a href="/admin/venues" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:text-[#B76E79] hover:bg-[#FFF8F6] rounded-lg transition-all <?= strpos($currentPath, '/admin/venues') === 0 ? 'bg-gradient-to-r from-[#B76E79]/10 to-[#D4A5A5]/10 text-[#B76E79] border border-[#E8D5D1]' : '' ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Virtual Tour
            </a>
            <?php if (Auth::isAdmin()): ?>
            <a href="/admin/newsletters" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:text-[#B76E79] hover:bg-[#FFF8F6] rounded-lg transition-all <?= $currentPath === '/admin/newsletters' ? 'bg-gradient-to-r from-[#B76E79]/10 to-[#D4A5A5]/10 text-[#B76E79] border border-[#E8D5D1]' : '' ?>">
                <i data-lucide="mail" class="w-5 h-5"></i>
                Newsletters
            </a>
            <?php endif; ?>
        </nav>

        <div class="p-4 border-t border-[#E8D5D1]">
            <div class="flex items-center mb-4 px-2">
                <div class="w-8 h-8 rounded-full bg-[#B76E79] flex items-center justify-center font-bold text-sm text-white">
                    <?= substr($user['name'] ?? 'A', 0, 1) ?>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-800"><?= htmlspecialchars($user['name'] ?? 'Admin') ?></p>
                    <p class="text-xs text-gray-500"><?= htmlspecialchars($user['email'] ?? '') ?></p>
                </div>
            </div>
            <a href="/logout" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors">
                <i data-lucide="log-out" class="w-5 h-5 mr-3"></i>
                Sign Out
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col" style="margin-left: 16rem;">
        <!-- Top Bar -->
        <header class="bg-white border-b border-[#E8D5D1] px-8 py-4 shadow-sm sticky top-0 z-10">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-800"><?= $pageTitle ?? $title ?? 'Dashboard' ?></h2>
                <div class="flex items-center gap-4">
                    <?php if (isset($headerAction)): ?>
                        <?= $headerAction ?>
                    <?php endif; ?>
                    <a href="/" target="_blank" class="text-sm text-gray-600 hover:text-[#B76E79] transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        View Site
                    </a>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] flex items-center justify-center text-white font-semibold shadow-md">
                        <?= substr($user['name'] ?? 'A', 0, 1) ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-8">
            <?= $content ?>
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>