<?php
$pageTitle = 'Analytics';
ob_start();
?>

<div class="space-y-6">
    <!-- Header Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($stats as $stat): ?>
        <div class="bg-gray-800 p-6 rounded-xl border border-gray-700">
            <p class="text-sm font-medium text-gray-400"><?= $stat['label'] ?></p>
            <div class="flex items-end justify-between mt-2">
                <h3 class="text-3xl font-bold text-white"><?= $stat['value'] ?></h3>
                <div class="flex items-center mb-1 bg-green-500/10 px-2 py-1 rounded">
                    <?php if ($stat['trend'] === 'up' || ($stat['label'] === 'Bounce Rate' && $stat['trend'] === 'down')): ?>
                         <i data-lucide="trending-up" class="w-4 h-4 text-green-500 mr-1"></i>
                         <span class="text-xs font-medium text-green-500"><?= $stat['change'] ?></span>
                    <?php else: ?>
                         <i data-lucide="trending-down" class="w-4 h-4 text-red-500 mr-1"></i>
                         <span class="text-xs font-medium text-red-500"><?= $stat['change'] ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Charts Placeholder -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 h-80 flex flex-col items-center justify-center">
            <div class="p-4 bg-gray-700/50 rounded-full mb-4">
                <i data-lucide="bar-chart-2" class="w-8 h-8 text-blue-500"></i>
            </div>
            <p class="text-gray-400">Visitor Traffic Chart (Placeholder)</p>
        </div>
         <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 h-80 flex flex-col items-center justify-center">
            <div class="p-4 bg-gray-700/50 rounded-full mb-4">
                <i data-lucide="pie-chart" class="w-8 h-8 text-purple-500"></i>
            </div>
            <p class="text-gray-400">Device Distribution (Placeholder)</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
