<?php
$pageTitle = 'Edit Liability Clause';
ob_start();
?>

<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl border-2 border-[#E8D5D1] shadow-sm p-6">
        <form action="/admin/liabilities/edit/<?= $liability['id'] ?>" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Clause Title</label>
                <input type="text" name="name" required value="<?= htmlspecialchars($liability['name']) ?>"
                    class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description (Content)</label>
                <textarea name="description" rows="6" required
                    class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all"><?= htmlspecialchars($liability['description']) ?></textarea>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="is_active" name="is_active" value="1" <?= $liability['is_active'] ? 'checked' : '' ?>
                    class="w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79] focus:ring-blue-500">
                <label for="is_active" class="ml-2 block text-sm text-gray-400">
                    Active (Available for events)
                </label>
            </div>

            <div class="pt-6 flex items-center justify-end gap-4 border-t-2 border-[#E8D5D1]">
                <a href="/admin/liabilities" class="px-6 py-2.5 text-sm font-semibold text-gray-700 hover:text-white transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-xl text-white text-sm font-medium rounded-lg transition-colors">
                    Update Clause
                </button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
