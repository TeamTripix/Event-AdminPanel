<?php
$pageTitle = 'Reports';
ob_start();
?>

<div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden">
    <div class="p-6 border-b border-gray-700 flex justify-between items-center">
        <h2 class="text-xl font-semibold text-white">Generated Reports</h2>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
            Generate New
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-700/50 text-gray-400 text-sm">
                    <th class="px-6 py-4 font-medium">Report Name</th>
                    <th class="px-6 py-4 font-medium">Type</th>
                    <th class="px-6 py-4 font-medium">Date</th>
                    <th class="px-6 py-4 font-medium">Size</th>
                    <th class="px-6 py-4 font-medium">Status</th>
                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                <?php foreach ($reports as $report): ?>
                <tr class="hover:bg-gray-700/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="p-2 bg-gray-700 rounded-lg mr-3">
                                <i data-lucide="file-text" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <span class="text-white font-medium"><?= $report['name'] ?></span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-400">
                        <span class="px-2 py-1 bg-gray-700 rounded text-xs uppercase"><?= $report['type'] ?></span>
                    </td>
                    <td class="px-6 py-4 text-gray-400"><?= $report['date'] ?></td>
                    <td class="px-6 py-4 text-gray-400"><?= $report['size'] ?></td>
                    <td class="px-6 py-4">
                        <?php if ($report['status'] === 'Available'): ?>
                            <span class="px-2 py-1 bg-green-500/10 text-green-500 rounded text-xs">Available</span>
                        <?php elseif ($report['status'] === 'Generating'): ?>
                            <span class="px-2 py-1 bg-yellow-500/10 text-yellow-500 rounded text-xs flex w-fit items-center">
                                <i data-lucide="loader-2" class="w-3 h-3 mr-1 animate-spin"></i> Processing
                            </span>
                        <?php else: ?>
                            <span class="px-2 py-1 bg-gray-700 text-gray-400 rounded text-xs">Archived</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button class="p-2 hover:bg-gray-700 rounded-lg text-gray-400 hover:text-white transition-colors">
                            <i data-lucide="download" class="w-5 h-5"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
