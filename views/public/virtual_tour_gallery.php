<?php
ob_start();
// Convert PHP array to JS for the carousel
$galleryJson = json_encode($venue['gallery']);
?>

<div class="fixed inset-0 z-50 bg-[#FFF8F6]/98 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-7xl h-[85vh] rounded-2xl shadow-2xl overflow-hidden border-2 border-[#E8D5D1] flex flex-col md:flex-row relative animate-scale-in">
        
        <!-- Close Button -->
        <a href="/virtual-tour" class="absolute top-4 right-4 z-50 p-2 bg-[#B76E79] hover:bg-[#D4A5A5] rounded-full text-white transition-colors shadow-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </a>

        <!-- Main Gallery Section (Left/Top) -->
        <div class="w-full md:w-2/3 h-1/2 md:h-full relative bg-[#FFF8F6] flex flex-col">
            <!-- Main Image -->
            <div class="relative flex-1 overflow-hidden group">
                <img id="main-image" src="" alt="Gallery Image" class="w-full h-full object-contain transition-opacity duration-500">
                
                <!-- Navigation Arrows -->
                <button onclick="prevImage()" class="absolute left-4 top-1/2 -translate-y-1/2 p-3 bg-[#B76E79]/90 hover:bg-[#B76E79] text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity transform hover:scale-110">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button onclick="nextImage()" class="absolute right-4 top-1/2 -translate-y-1/2 p-3 bg-[#B76E79]/90 hover:bg-[#B76E79] text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity transform hover:scale-110">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>

                <!-- Status & Controls -->
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-4 bg-[#B76E79]/90 rounded-full px-4 py-2 backdrop-blur-sm">
                    <span id="counter" class="text-white text-sm font-medium">1 / 1</span>
                    <button onclick="togglePlay()" id="play-btn" class="text-white hover:text-[#D4A5A5]">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Thumbnails Strip -->
            <div class="h-24 bg-[#FFF8F6] p-4 border-t border-[#E8D5D1] flex gap-2 overflow-x-auto custom-scrollbar">
                <?php foreach ($venue['gallery'] as $idx => $img): ?>
                <button onclick="setImage(<?= $idx ?>)" class="relative w-20 h-16 flex-shrink-0 rounded-lg overflow-hidden border-2 border-transparent hover:border-[#B76E79] transition-all thumbnail-btn" data-index="<?= $idx ?>">
                    <img src="<?= htmlspecialchars($img) ?>" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/20 hover:bg-transparent transition-colors"></div>
                </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Details Sidebar (Right/Bottom) -->
        <div class="w-full md:w-1/3 h-1/2 md:h-full bg-white p-8 overflow-y-auto border-l border-[#E8D5D1]">
            <span class="inline-block px-3 py-1 bg-[#B76E79]/10 text-[#B76E79] rounded-full text-xs font-medium border border-[#B76E79]/20 mb-4">
                <?= htmlspecialchars($venue['type']) ?>
            </span>
            
            <h2 class="text-3xl font-bold text-gray-800 mb-4 leading-tight">
                <?= htmlspecialchars($venue['name']) ?>
            </h2>
            
            <p class="text-gray-600 mb-8 leading-relaxed">
                <?= htmlspecialchars($venue['description']) ?>
            </p>

            <div class="space-y-6">
                <!-- Capacity -->
                <div class="flex items-center gap-3 p-4 bg-[#FFF8F6] rounded-xl border border-[#E8D5D1]">
                    <div class="p-2 bg-[#B76E79]/10 rounded-lg">
                        <svg class="w-5 h-5 text-[#B76E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Capacity</p>
                        <p class="text-gray-800 font-semibold"><?= htmlspecialchars($venue['capacity']) ?></p>
                    </div>
                </div>

                <!-- Features -->
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <svg class="w-4 h-4 text-[#B76E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                        <h3 class="text-sm font-semibold text-gray-800 uppercase tracking-wider">Key Features</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($venue['features'] as $feature): ?>
                        <span class="px-3 py-1.5 bg-[#FFF8F6] text-gray-700 text-sm rounded-lg border border-[#E8D5D1] hover:border-[#B76E79] transition-colors cursor-default">
                            <?= htmlspecialchars($feature) ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="mt-8 pt-8 border-t border-[#E8D5D1] space-y-3">
                <a href="/contact" class="flex w-full justify-center items-center py-4 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white font-semibold rounded-xl transition-all hover:scale-[1.02]">
                    Book This Venue
                </a>
                <a href="/virtual-tour" class="flex w-full justify-center items-center py-4 bg-[#FFF8F6] hover:bg-[#E8D5D1] text-gray-700 font-medium rounded-xl transition-all border border-[#E8D5D1]">
                    Back to Gallery
                </a>
            </div>
        </div>
    </div>
</div>

<script>
const gallery = <?= $galleryJson ?>;
let currentIndex = 0;
let isPlaying = true;
let interval;

const mainImage = document.getElementById('main-image');
const counter = document.getElementById('counter');
const playBtn = document.getElementById('play-btn');
const thumbnails = document.querySelectorAll('.thumbnail-btn');

function updateView() {
    // Fade out
    mainImage.style.opacity = '0';
    
    setTimeout(() => {
        mainImage.src = gallery[currentIndex];
        mainImage.style.opacity = '1';
    }, 150); // Short delay for fade effect

    counter.textContent = `${currentIndex + 1} / ${gallery.length}`;
    
    // Update active thumbnail
    thumbnails.forEach((thumb, idx) => {
        if (idx === currentIndex) {
            thumb.classList.add('border-[#B76E79]', 'ring-2', 'ring-[#B76E79]/20');
            thumb.classList.remove('border-transparent');
        } else {
            thumb.classList.remove('border-[#B76E79]', 'ring-2', 'ring-[#B76E79]/20');
            thumb.classList.add('border-transparent');
        }
    });
}

function nextImage() {
    currentIndex = (currentIndex + 1) % gallery.length;
    updateView();
}

function prevImage() {
    currentIndex = (currentIndex - 1 + gallery.length) % gallery.length;
    updateView();
}

function setImage(idx) {
    currentIndex = idx;
    updateView();
    // Stop autoplay if user manually interacts
    // stopPlay(); 
}

function togglePlay() {
    if (isPlaying) {
        stopPlay();
    } else {
        startPlay();
    }
}

function startPlay() {
    isPlaying = true;
    playBtn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"></path></svg>'; // Pause icon
    interval = setInterval(nextImage, 3000);
}

function stopPlay() {
    isPlaying = false;
    playBtn.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>'; // Play icon
    clearInterval(interval);
}

// Initial load
updateView();
startPlay();

// Keyboard navigation
document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') nextImage();
    if (e.key === 'ArrowLeft') prevImage();
    if (e.key === 'Escape') window.location.href = '/virtual-tour';
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php'; // Reuse public layout for fonts/tailwind/etc, even though we full screen overlay
?>
