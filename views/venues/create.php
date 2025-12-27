<?php $title = 'Create Venue'; ?>
<?php ob_start(); ?>

<div class="mb-6 flex items-center justify-between">
    <h1 class="text-3xl font-semibold text-gray-800">Create New Venue</h1>
    <a href="/admin/venues" class="text-gray-600 hover:text-[#B76E79] transition-colors flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Back to List
    </a>
</div>

<div class="bg-white rounded-xl border border-[#E8D5D1] p-8 max-w-4xl mx-auto shadow-sm">
    <?php if (isset($error)): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Venue Name</label>
                <input type="text" name="name" required class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-3 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>

            <!-- Type -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Type (e.g., Ballroom, Outdoor)</label>
                <input type="text" name="type" required class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-3 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
            <textarea name="description" rows="4" required class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-3 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Capacity -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Capacity</label>
                <input type="text" name="capacity" placeholder="e.g. 500 guests" required class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-3 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>

            <!-- Cover Image -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Cover Image</label>
                <input type="file" name="cover_image" accept="image/*" required class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gradient-to-r file:from-[#B76E79] file:to-[#D4A5A5] file:text-white hover:file:shadow-lg transition-all">
            </div>
        </div>

        <!-- Features -->
        <div>
            <div class="flex items-center justify-between mb-3">
                <label class="block text-sm font-semibold text-gray-700">Features</label>
                <button type="button" onclick="addFeature()" class="text-sm text-[#B76E79] hover:text-[#D4A5A5] font-medium transition-colors">+ Add Feature</button>
            </div>
            <div id="features-container" class="space-y-3">
                <input type="text" name="features[]" placeholder="Feature (e.g. WiFi)" class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 text-sm focus:border-[#B76E79] focus:ring-2 focus:ring-[#B76E79] outline-none transition-all">
                <input type="text" name="features[]" placeholder="Feature" class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 text-sm focus:border-[#B76E79] focus:ring-2 focus:ring-[#B76E79] outline-none transition-all">
            </div>
        </div>

        <!-- Gallery -->
        <div>
             <label class="block text-sm font-semibold text-gray-700 mb-2">Gallery Images</label>
             <input type="file" name="gallery[]" accept="image/*" multiple onchange="previewImages(this)" class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gradient-to-r file:from-[#B76E79] file:to-[#D4A5A5] file:text-white hover:file:shadow-lg transition-all">
             <p class="text-xs text-gray-500 mt-2">Select multiple files to upload.</p>
             <div id="image-preview" class="mt-4 grid grid-cols-4 md:grid-cols-6 gap-2"></div>
        </div>

        <div class="pt-6 border-t-2 border-[#E8D5D1] flex justify-end gap-3">
            <a href="/admin/venues" class="px-6 py-3 border-2 border-[#E8D5D1] text-gray-700 rounded-lg font-medium hover:bg-[#FFF8F6] transition-all">
                Cancel
            </a>
            <button type="submit" class="bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-xl text-white px-8 py-3 rounded-lg font-semibold transition-all shadow-lg shadow-[#B76E79]/20">
                Create Venue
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
    input.className = 'w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 text-sm focus:border-[#B76E79] focus:ring-2 focus:ring-[#B76E79] outline-none transition-all';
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
                div.className = 'relative group aspect-square rounded-lg overflow-hidden border-2 border-[#E8D5D1]';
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
