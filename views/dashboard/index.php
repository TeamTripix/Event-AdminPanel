<?php
$pageTitle = 'Dashboard';
ob_start();
?>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <?php foreach ($stats as $stat): ?>
    <div class="bg-white p-6 rounded-xl border-2 border-[#E8D5D1] hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-gray-600"><?= $stat['title'] ?></p>
            <div class="<?= $stat['bg'] ?> p-2 rounded-lg">
                <i data-lucide="<?= $stat['icon'] ?>" class="w-5 h-5 <?= $stat['color'] ?>"></i>
            </div>
        </div>
        <div>
            <div class="text-2xl font-bold text-gray-800"><?= $stat['value'] ?></div>
            <div class="flex items-center gap-1 mt-2">
                <?php if ($stat['trend'] === 'up'): ?>
                    <i data-lucide="trending-up" class="w-4 h-4 text-green-500"></i>
                    <span class="text-sm text-green-500"><?= $stat['change'] ?></span>
                <?php else: ?>
                    <i data-lucide="trending-down" class="w-4 h-4 text-red-500"></i>
                    <span class="text-sm text-red-500"><?= $stat['change'] ?></span>
                <?php endif; ?>
                <span class="text-sm text-gray-500 ml-1">from last month</span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white border-2 border-[#E8D5D1] rounded-xl overflow-hidden shadow-sm">
        <div class="p-6 border-b-2 border-[#E8D5D1] flex justify-between items-center bg-gradient-to-r from-[#FFF8F6] to-white">
            <h3 class="font-semibold text-lg text-gray-800">Recent Activity</h3>
            <span class="px-2 py-1 bg-[#B76E79]/10 text-xs rounded text-[#B76E79] border border-[#B76E79]/20">Today</span>
        </div>
        <div class="p-6">
            <div class="space-y-6">
                <?php foreach ($activities as $activity): ?>
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] flex items-center justify-center flex-shrink-0 shadow-sm">
                        <span class="font-semibold text-white"><?= $activity['initial'] ?></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-medium text-gray-800"><?= $activity['user'] ?></span>
                            <span class="text-gray-600"><?= $activity['action'] ?></span>
                            <span class="font-medium text-[#B76E79]"><?= $activity['target'] ?></span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-500 mt-1">
                            <i data-lucide="<?= $activity['icon'] ?>" class="w-3 h-3"></i>
                            <span><?= $activity['time'] ?></span>
                            <?php 
                            $badgeParams = match($activity['status']) {
                                'success' => ['bg' => 'bg-green-500/10', 'text' => 'text-green-500'],
                                'warning' => ['bg' => 'bg-orange-500/10', 'text' => 'text-orange-500'],
                                default => ['bg' => 'bg-blue-500/10', 'text' => 'text-blue-500'],
                            };
                            ?>
                            <span class="ml-auto px-2 py-0.5 rounded text-xs border border-transparent <?= $badgeParams['bg'] ?> <?= $badgeParams['text'] ?>">
                                <?= $activity['status'] ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions (Placeholder for now, or copy from React if needed) -->
    <div class="bg-white border-2 border-[#E8D5D1] rounded-xl p-6 shadow-sm">
        <h3 class="font-semibold text-lg text-gray-800 mb-6">Quick Actions</h3>
        <div class="grid grid-cols-2 gap-4">
            <a href="/admin/events/create" class="flex flex-col items-center justify-center p-6 bg-[#FFF8F6] hover:bg-[#F5E6E8] rounded-xl border-2 border-[#E8D5D1] hover:border-[#B76E79] transition-all group cursor-pointer">
                <div class="p-4 bg-[#B76E79]/10 rounded-full group-hover:bg-[#B76E79]/20 transition-colors mb-3">
                    <i data-lucide="plus" class="w-6 h-6 text-[#B76E79]"></i>
                </div>
                <span class="font-medium text-gray-700 group-hover:text-[#B76E79]">New Event</span>
            </a>
            <a href="/admin/users/create" class="flex flex-col items-center justify-center p-6 bg-[#FFF8F6] hover:bg-[#F5E6E8] rounded-xl border-2 border-[#E8D5D1] hover:border-[#B76E79] transition-all group cursor-pointer">
                <div class="p-4 bg-[#D4A5A5]/10 rounded-full group-hover:bg-[#D4A5A5]/20 transition-colors mb-3">
                    <i data-lucide="user-plus" class="w-6 h-6 text-[#D4A5A5]"></i>
                </div>
                <span class="font-medium text-gray-700 group-hover:text-[#D4A5A5]">Add User</span>
            </a>
            <button class="flex flex-col items-center justify-center p-6 bg-[#FFF8F6] hover:bg-[#F5E6E8] rounded-xl border-2 border-[#E8D5D1] hover:border-green-500 transition-all group cursor-pointer">
                <div class="p-4 bg-green-500/10 rounded-full group-hover:bg-green-500/20 transition-colors mb-3">
                    <i data-lucide="file-down" class="w-6 h-6 text-green-500"></i>
                </div>
                <span class="font-medium text-gray-700 group-hover:text-green-600">Export Report</span>
            </button>
             <button class="flex flex-col items-center justify-center p-6 bg-[#FFF8F6] hover:bg-[#F5E6E8] rounded-xl border-2 border-[#E8D5D1] hover:border-orange-500 transition-all group cursor-pointer">
                <div class="p-4 bg-orange-500/10 rounded-full group-hover:bg-orange-500/20 transition-colors mb-3">
                    <i data-lucide="settings" class="w-6 h-6 text-orange-500"></i>
                </div>
                <span class="font-medium text-gray-700 group-hover:text-orange-600">System Config</span>
            </button>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
