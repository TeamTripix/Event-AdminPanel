<?php $title = 'Edit Venue'; ?>
<?php ob_start(); ?>

<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-semibold text-gray-800">Edit Venue: <?= htmlspecialchars($venue['name']) ?></h1>
    <a href="/admin/venues" class="text-gray-600 hover:text-[#B76E79] transition-colors">Back to List</a>
</div>

<div class="bg-white rounded-xl border-2 border-[#E8D5D1] shadow-sm p-6 max-w-4xl mx-auto">
    <?php if (isset($error)): ?>
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded mb-6">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Venue Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($venue['name']) ?>" required class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>

            <!-- Type -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Type</label>
                <input type="text" name="type" value="<?= htmlspecialchars($venue['type']) ?>" required class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="4" required class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all"><?= htmlspecialchars($venue['description']) ?></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Capacity -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Capacity</label>
                <input type="text" name="capacity" value="<?= htmlspecialchars($venue['capacity']) ?>" required class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>

            <!-- Cover Image -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Cover Image (Leave blank to keep)</label>
                <input type="file" name="cover_image" accept="image/*" class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-300 focus:outline-none file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gradient-to-r file:from-[#B76E79] file:to-[#D4A5A5] file:text-white hover:file:shadow-lg">
                <?php if ($venue['cover_image']): ?>
                    <div class="mt-2">
                        <img src="<?= htmlspecialchars($venue['cover_image']) ?>" class="h-20 w-auto rounded border-2 border-[#E8D5D1]">
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Features -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-semibold text-gray-700">Features</label>
                <button type="button" onclick="addFeature()" class="text-xs text-[#B76E79] hover:text-[#D4A5A5]">Add Feature</button>
            </div>
            <div id="features-container" class="space-y-2">
                <?php foreach ($venue['features'] as $feature): ?>
                    <div class="flex gap-2">
                        <input type="text" name="features[]" value="<?= htmlspecialchars($feature) ?>" class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 text-sm focus:border-[#B76E79] outline-none">
                    </div>
                <?php endforeach; ?>
                <!-- Add one empty one if none exist -->
                <?php if (empty($venue['features'])): ?>
                    <input type="text" name="features[]" placeholder="Feature" class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 text-sm focus:border-[#B76E79] outline-none">
                <?php endif; ?>
            </div>
        </div>

        <!-- Gallery -->
        <div>
             <label class="block text-sm font-semibold text-gray-700 mb-1">Gallery Images (Append New)</label>
             <input type="file" name="gallery[]" accept="image/*" multiple onchange="previewImages(this)" class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-300 focus:outline-none file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gradient-to-r file:from-[#B76E79] file:to-[#D4A5A5] file:text-white hover:file:shadow-lg">
             
             <!-- New files preview -->
             <div id="image-preview" class="mt-4 grid grid-cols-4 md:grid-cols-6 gap-2"></div>

             <?php if (!empty($venue['gallery'])): ?>
             <h4 class="text-xs font-semibold text-gray-500 uppercase mt-4 mb-2">Existing Images</h4>
             <div class="grid grid-cols-4 md:grid-cols-6 gap-3">
                 <?php foreach ($venue['gallery'] as $img): ?>
                 <div class="relative group aspect-square rounded overflow-hidden border-2 border-[#E8D5D1]">
                     <img src="<?= htmlspecialchars($img) ?>" class="w-full h-full object-cover">
                     <label class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer">
                         <input type="checkbox" name="delete_gallery[]" value="<?= htmlspecialchars($img) ?>" class="mr-2 w-5 h-5 rounded border-gray-500 text-red-600 focus:ring-red-500">
                         <span class="text-white text-sm font-medium">Delete</span>
                     </label>
                 </div>
                 <?php endforeach; ?>
             </div>
             <p class="text-xs text-gray-500 mt-1">Check to delete existing images.</p>
             <?php endif; ?>
        </div>

        <div class="pt-4 border-t-2 border-[#E8D5D1] flex justify-end">
            <button type="submit" class="bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-xl text-white px-6 py-2.5 rounded-lg font-medium transition-colors shadow-lg shadow-blue-500/20">
                Update Venue
            </button>
        </div>
    </form>
</div>

<script>
function addFeature() {
    const container = document.getElementById('features-container');
    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'features[]';
    input.placeholder = 'Feature';
    input.className = 'w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 text-sm focus:border-[#B76E79] outline-none mt-2';
    container.appendChild(input);
}

function previewImages(input) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    if (input.files) {
        Array.from(input.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative group aspect-square rounded overflow-hidden border-2 border-[#E8D5D1]';
                div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                preview.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    }
}
</script>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
