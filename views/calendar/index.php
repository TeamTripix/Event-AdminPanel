<?php
$pageTitle = 'Calendar';
ob_start();
?>

<div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden">
    <div class="p-6 border-b border-gray-700 flex justify-between items-center">
        <h2 class="text-xl font-bold text-white"><?= date('F Y') ?></h2>
        <div class="flex gap-2">
            <button class="p-2 hover:bg-gray-700 rounded-lg transition-colors">
                <i data-lucide="chevron-left" class="w-5 h-5 text-gray-400"></i>
            </button>
            <button class="p-2 hover:bg-gray-700 rounded-lg transition-colors">
                <i data-lucide="chevron-right" class="w-5 h-5 text-gray-400"></i>
            </button>
        </div>
    </div>
    
    <div class="grid grid-cols-7 border-b border-gray-700">
        <?php foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day): ?>
            <div class="p-4 text-center text-sm font-medium text-gray-400 border-r border-gray-700 last:border-r-0">
                <?= $day ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-7 auto-rows-fr">
        <?php
        // Simple calendar logic for current month
        $daysInMonth = date('t');
        $startDay = date('w', strtotime(date('Y-m-01')));
        $currentDay = 1;
        
        // Empty cells before start of month
        for ($i = 0; $i < $startDay; $i++): ?>
            <div class="h-32 p-2 border-r border-b border-gray-700 last:border-r-0 bg-gray-800/50"></div>
        <?php endfor;

        // Days of month
        while ($currentDay <= $daysInMonth): 
            $dateStr = date('Y-m-d', strtotime(date('Y-m-') . $currentDay));
            ?>
            <div class="h-32 p-2 border-r border-b border-gray-700 last:border-r-0 hover:bg-gray-700/30 transition-colors relative group">
                <span class="text-sm font-medium <?= $dateStr === date('Y-m-d') ? 'bg-blue-500 text-white w-6 h-6 rounded-full flex items-center justify-center' : 'text-gray-400' ?>">
                    <?= $currentDay ?>
                </span>
                
                <div class="mt-2 space-y-1">
                    <?php foreach ($calendarEvents as $event): 
                        if ($event['date'] === $dateStr): ?>
                        <div class="text-xs p-1 rounded <?= $event['color'] ?> text-white truncate cursor-pointer hover:opacity-80">
                            <?= $event['title'] ?>
                        </div>
                    <?php endif; endforeach; ?>
                </div>
            </div>
        <?php 
            $currentDay++;
            // New row if end of week
            if (($startDay + $currentDay - 1) % 7 == 0 && $currentDay <= $daysInMonth) {
               // handled by grid automatically
            }
        endwhile; 
        
        // Fill remaining cells
        $totalCells = $startDay + $daysInMonth;
        $remaining = 7 - ($totalCells % 7);
        if ($remaining < 7) {
            for ($i = 0; $i < $remaining; $i++): ?>
                <div class="h-32 p-2 border-r border-b border-gray-700 last:border-r-0 bg-gray-800/50"></div>
            <?php endfor;
        }
        ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
