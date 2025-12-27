<?php $title = 'Manage Venues'; ?>
<?php ob_start(); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-semibold text-gray-800">Venues</h1>
    <a href="/admin/venues/create" class="bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white px-6 py-3 rounded-lg flex items-center gap-2 transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add Venue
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
                placeholder="Search venues by name, description, or type..." 
                class="w-full pl-10 pr-4 py-2.5 border-2 border-[#E8D5D1] rounded-lg focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] transition-all"
            >
        </div>
        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white rounded-lg flex items-center gap-2 transition-all font-medium">
            <i data-lucide="search" class="w-4 h-4"></i>
            Search
        </button>
        <?php if (!empty($search)): ?>
            <a href="/admin/venues" class="px-5 py-2.5 bg-white border-2 border-[#E8D5D1] hover:border-[#B76E79] text-gray-700 rounded-lg flex items-center gap-2 transition-all font-medium">
                <i data-lucide="x" class="w-4 h-4"></i>
                Clear
            </a>
        <?php endif; ?>
    </form>
</div>

<div class="bg-white rounded-xl border border-[#E8D5D1] overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gradient-to-r from-[#FFF8F6] to-white text-gray-700 uppercase font-semibold border-b-2 border-[#E8D5D1]">
                <tr>
                    <th class="px-6 py-4">Venue</th>
                    <th class="px-6 py-4">Type</th>
                    <th class="px-6 py-4">Capacity</th>
                    <th class="px-6 py-4">Features</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8D5D1]">
                <?php foreach ($venues as $venue): ?>
                <tr class="hover:bg-[#FFF8F6] transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-800 flex items-center gap-3">
                        <?php if ($venue['cover_image']): ?>
                            <img src="<?= htmlspecialchars($venue['cover_image']) ?>" class="w-12 h-12 rounded-lg object-cover border-2 border-[#E8D5D1] shadow-sm">
                        <?php else: ?>
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] flex items-center justify-center text-white text-xs font-semibold">No Img</div>
                        <?php endif; ?>
                        <span class="font-semibold"><?= htmlspecialchars($venue['name']) ?></span>
                    </td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($venue['type']) ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($venue['capacity']) ?></td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r from-[#B76E79]/10 to-[#D4A5A5]/10 text-[#B76E79] border border-[#E8D5D1]">
                            <?= count($venue['features']) ?> features
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <a href="/virtual-tour/gallery/<?= $venue['id'] ?>" target="_blank" class="text-gray-500 hover:text-[#B76E79] transition-colors inline-flex items-center" title="View Public">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </a>
                        <a href="/admin/venues/edit/<?= $venue['id'] ?>" class="text-[#B76E79] hover:text-[#D4A5A5] transition-colors font-medium">Edit</a>
                        <a href="/admin/venues/delete/<?= $venue['id'] ?>" onclick="return confirm('Are you sure you want to delete this venue?')" class="text-red-500 hover:text-red-600 transition-colors font-medium">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($venues)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            <p class="text-lg font-medium">No venues found</p>
                            <a href="/admin/venues/create" class="text-[#B76E79] hover:underline">Create your first venue</a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
        
        <?php if (!empty($venues)): ?>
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

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
