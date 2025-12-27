<?php
$pageTitle = 'Events Management';
ob_start();
?>

<div class="flex justify-between items-center mb-6">
    <h3 class="text-lg font-semibold text-gray-700">All Events</h3>
    <a href="/admin/events/create" class="px-5 py-2.5 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white rounded-lg flex items-center gap-2 transition-all font-medium">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Create Event
    </a>
</div>

<!-- Search Form -->
<div class="mb-6">
    <form method="GET" class="flex gap-3 items-center">
        <div class="relative flex-1 max-w-md">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
            <input 
                type="text" 
                name="search" 
                value="<?= htmlspecialchars($search ?? '') ?>" 
                placeholder="Search events by name..." 
                class="w-full pl-10 pr-4 py-2.5 border-2 border-[#E8D5D1] rounded-lg focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] transition-all"
            >
        </div>
        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white rounded-lg flex items-center gap-2 transition-all font-medium">
            <i data-lucide="search" class="w-4 h-4"></i>
            Search
        </button>
        <?php if (!empty($search)): ?>
            <a href="/admin/events" class="px-5 py-2.5 bg-white border-2 border-[#E8D5D1] hover:border-[#B76E79] text-gray-700 rounded-lg flex items-center gap-2 transition-all font-medium">
                <i data-lucide="x" class="w-4 h-4"></i>
                Clear
            </a>
        <?php endif; ?>
    </form>
</div>

<div class="bg-white rounded-xl border-2 border-[#E8D5D1] overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-700">
            <thead class="bg-gradient-to-r from-[#FFF8F6] to-[#F5E6E8] text-gray-800 font-semibold border-b-2 border-[#E8D5D1]">
                <tr>
                    <th class="px-6 py-4">Event</th>
                    <th class="px-6 py-4">Date & Time</th>
                    <th class="px-6 py-4">Location</th>
                    <th class="px-6 py-4">Price</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8D5D1]">
                <?php if (count($events) > 0): ?>
                    <?php foreach ($events as $event): ?>
                    <tr class="hover:bg-[#FFF8F6] transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-[#B76E79]/10 to-[#D4A5A5]/10 flex items-center justify-center shrink-0 border border-[#E8D5D1]">
                                    <i data-lucide="calendar" class="w-5 h-5 text-[#B76E79]"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800"><?= htmlspecialchars($event['title']) ?></h3>
                                    <p class="text-xs text-gray-500"><?= htmlspecialchars($event['event_type']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-800 font-medium"><?= date('M j, Y', strtotime($event['date'])) ?></div>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($event['time']) ?></div>
                        </td>
                        <td class="px-6 py-4 text-gray-800"><?= htmlspecialchars($event['location']) ?></td>
                        <td class="px-6 py-4 text-gray-800 font-medium">$<?= number_format($event['price'], 2) ?></td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $event['is_active'] ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' ?>">
                                <?= $event['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="/admin/events/edit/<?= $event['id'] ?>" class="p-2 hover:bg-[#B76E79]/10 rounded-lg text-[#B76E79] hover:text-[#D4A5A5] transition-colors" title="Edit">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <form action="/admin/events/delete/<?= $event['id'] ?>" method="POST" onsubmit="return confirm('Are you sure?');" class="inline">
                                    <button type="submit" class="p-2 hover:bg-red-50 rounded-lg text-red-600 hover:text-red-700 transition-colors" title="Delete">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 rounded-full bg-[#FFF8F6] flex items-center justify-center border-2 border-[#E8D5D1]">
                                    <i data-lucide="calendar-x" class="w-8 h-8 text-[#B76E79]"></i>
                                </div>
                                <p class="text-gray-600 font-medium">No events found</p>
                                <p class="text-sm text-gray-500">Start by creating your first event!</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php if (count($events) > 0): ?>
        <div class="px-6 py-4 border-t border-[#E8D5D1] bg-[#FFF8F6]/50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="text-sm text-gray-500">
                    Showing page <span class="font-medium"><?= $page ?></span> of <span class="font-medium"><?= $totalPages ?></span>
                </div>
                <form method="GET" class="flex items-center gap-2">
                    <?php if (!empty($search)): ?>
                        <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                    <?php endif; ?>
                    <label for="limit" class="text-xs text-gray-500 font-medium">Per page:</label>
                    <select name="limit" id="limit" onchange="this.form.submit()" class="text-sm border-gray-300 rounded-md focus:ring-[#B76E79] focus:border-[#B76E79]">
                        <option value="5" <?= isset($_GET['limit']) && $_GET['limit'] == 5 ? 'selected' : '' ?>>5</option>
                        <option value="10" <?= !isset($_GET['limit']) || $_GET['limit'] == 10 ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= isset($_GET['limit']) && $_GET['limit'] == 25 ? 'selected' : '' ?>>25</option>
                        <option value="50" <?= isset($_GET['limit']) && $_GET['limit'] == 50 ? 'selected' : '' ?>>50</option>
                    </select>
                </form>
            </div>
            
            <?php if (isset($totalPages) && $totalPages > 1): ?>
            <div class="flex items-center gap-2">
                <?php 
                    $limitParam = isset($_GET['limit']) ? '&limit=' . (int)$_GET['limit'] : ''; 
                    $searchParam = !empty($search) ? '&search=' . urlencode($search) : '';
                ?>
                <a href="<?= $page > 1 ? '?page=' . ($page - 1) . $limitParam . $searchParam : '#' ?>" 
                   class="px-3 py-1 bg-white border border-[#E8D5D1] rounded-lg text-sm font-medium <?= $page > 1 ? 'text-gray-700 hover:border-[#B76E79] hover:text-[#B76E79] shadow-sm' : 'text-gray-300 cursor-not-allowed' ?> transition-all">
                    Previous
                </a>
                <a href="<?= $page < $totalPages ? '?page=' . ($page + 1) . $limitParam . $searchParam : '#' ?>" 
                   class="px-3 py-1 bg-white border border-[#E8D5D1] rounded-lg text-sm font-medium <?= $page < $totalPages ? 'text-gray-700 hover:border-[#B76E79] hover:text-[#B76E79] shadow-sm' : 'text-gray-300 cursor-not-allowed' ?> transition-all">
                    Next
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
