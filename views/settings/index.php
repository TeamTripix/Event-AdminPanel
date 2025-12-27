<?php
$pageTitle = 'Settings';
ob_start();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Sidebar for Settings -->
    <div class="md:col-span-1 space-y-2">
        <button class="w-full text-left px-4 py-3 rounded-lg bg-blue-600/10 text-blue-500 font-medium flex items-center">
            <i data-lucide="user" class="w-5 h-5 mr-3"></i>
            Profile Settings
        </button>
        <button class="w-full text-left px-4 py-3 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-colors flex items-center">
            <i data-lucide="lock" class="w-5 h-5 mr-3"></i>
            Security
        </button>
        <button class="w-full text-left px-4 py-3 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-colors flex items-center">
            <i data-lucide="bell" class="w-5 h-5 mr-3"></i>
            Notifications
        </button>
         <button class="w-full text-left px-4 py-3 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition-colors flex items-center">
            <i data-lucide="palette" class="w-5 h-5 mr-3"></i>
            Appearance
        </button>
    </div>

    <!-- Settings Content -->
    <div class="md:col-span-2 space-y-6">
        <!-- Profile Section -->
        <div class="bg-gray-800 rounded-xl border border-gray-700 p-6">
            <h3 class="text-xl font-bold text-white mb-6">Profile Information</h3>
            
            <form class="space-y-4">
                <div class="flex items-center mb-6">
                    <div class="w-20 h-20 rounded-full bg-blue-500 flex items-center justify-center text-3xl font-bold text-white mr-6">
                        <?= substr($user['name'] ?? 'A', 0, 1) ?>
                    </div>
                    <div>
                        <button type="button" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Change Avatar
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Full Name</label>
                        <input type="text" value="<?= htmlspecialchars($user['name'] ?? 'Admin') ?>" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Email Address</label>
                        <input type="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">Bio</label>
                    <textarea rows="3" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500"></textarea>
                </div>

                <div class="pt-4 border-t border-gray-700 flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Preferences (Mock) -->
        <div class="bg-gray-800 rounded-xl border border-gray-700 p-6">
            <h3 class="text-xl font-bold text-white mb-6">Preferences</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white font-medium">Email Notifications</p>
                        <p class="text-sm text-gray-400">Receive emails about new events</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white font-medium">Dark Mode</p>
                        <p class="text-sm text-gray-400">Always use dark theme</p>
                    </div>
                     <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked disabled class="sr-only peer">
                         <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 opacity-50"></div>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
