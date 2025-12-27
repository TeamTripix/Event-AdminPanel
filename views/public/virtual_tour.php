<?php
// Layout is handled by the controller's include structure or we include it here
// We'll wrap content in Layout
ob_start();
?>

<div class="min-h-screen bg-gray-950">
    <!-- Hero Section -->
    <section class="relative py-24 px-4 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 via-blue-900/10 to-gray-950"></div>
        <div class="container mx-auto relative z-10">
            <div class="max-w-3xl mx-auto text-center animate-fade-in">
                <span class="inline-block mb-4 px-4 py-1 rounded-full text-sm font-medium bg-blue-600/10 text-blue-400 border border-blue-600/20">
                    Interactive Experience
                </span>
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 tracking-tight">
                    Explore Our Venues
                </h1>
                <p class="text-xl text-gray-400 leading-relaxed max-w-2xl mx-auto">
                    Take a virtual tour of our world-class event spaces. Click on any venue to see detailed views and features.
                </p>
            </div>
        </div>
    </section>

<!-- Venue Gallery Grid -->
<section id="venues" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Our Elegant Venues</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Discover the perfect setting for your special event</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($venues as $index => $venue): ?>
            <a href="/virtual-tour/gallery/<?= $venue['id'] ?>" class="group relative bg-white rounded-xl overflow-hidden border-2 border-[#E8D5D1] hover:border-[#B76E79] hover:shadow-2xl hover:shadow-[#B76E79]/20 transition-all duration-500 cursor-pointer block" 
                style="animation-delay: <?= $index * 0.1 ?>s">
                
                <!-- Image Container -->
                <div class="relative h-64 overflow-hidden">
                    <img src="<?= htmlspecialchars($venue['cover_image']) ?>" alt="<?= htmlspecialchars($venue['name']) ?>" 
                         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <!-- Badge -->
                    <div class="absolute top-4 right-4 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] text-white px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wider shadow-lg">
                        <?= htmlspecialchars($venue['type']) ?>
                    </div>
                    
                    <!-- View Gallery Button (appears on hover) -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        <span class="bg-white text-[#B76E79] px-6 py-3 rounded-full font-semibold shadow-2xl transform group-hover:scale-110 transition-transform">
                            View Gallery
                        </span>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-[#B76E79] transition-colors">
                        <?= htmlspecialchars($venue['name']) ?>
                    </h3>
                    <p class="text-gray-600 mb-6 line-clamp-2 text-sm leading-relaxed">
                        <?= htmlspecialchars($venue['description']) ?>
                    </p>
                    
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-2 text-gray-500">
                            <svg class="w-4 h-4 text-[#B76E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <span><?= htmlspecialchars($venue['capacity']) ?></span>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 bg-[#FFF8F6] text-[#B76E79] rounded-full text-xs font-medium border border-[#E8D5D1]">
                            <?= count($venue['features']) ?> Features
                        </span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

    <!-- Features Section -->
<section class="py-20 bg-[#FFF8F6]">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose Our Venues?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Experience elegance and sophistication in every detail</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-[#E8D5D1] text-center hover:shadow-lg transition-all">
                <div class="w-16 h-16 bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] text-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Premium Quality</h3>
                <p class="text-gray-600">State-of-the-art facilities with elegant finishes and modern amenities</p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-[#E8D5D1] text-center hover:shadow-lg transition-all">
                <div class="w-16 h-16 bg-gradient-to-br from-[#D4A5A5] to-[#E8D5D1] text-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Flexible Spaces</h3>
                <p class="text-gray-600">Versatile venues that adapt to your vision and requirements</p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-[#E8D5D1] text-center hover:shadow-lg transition-all">
                <div class="w-16 h-16 bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] text-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">24/7 Support</h3>
                <p class="text-gray-600">Dedicated team ready to assist you every step of the way</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRjMC0yLjIxLTEuNzktNC00LTRzLTQgMS43OS00IDQgMS43OSA0IDQgNCA0LTEuNzkgNC00em0wLTE4YzAtMi4yMS0xLjc5LTQtNC00cy00IDEuNzktNCA0IDEuNzkgNCA0IDQgNC0xLjc5IDQtNHoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-20"></div>
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 drop-shadow-lg">Ready to Book Your Perfect Venue?</h2>
        <p class="text-xl text-white/95 mb-10 max-w-2xl mx-auto drop-shadow-md">
            Let us help you create an unforgettable event in one of our elegant spaces.
        </p>
        <div class="flex justify-center gap-4">
            <a href="/contact" class="bg-white text-[#B76E79] px-8 py-3 rounded-full font-semibold hover:shadow-2xl transition-all hover:scale-105">
                Contact Us
            </a>
            <a href="/" class="bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white px-8 py-3 rounded-full font-semibold transition-all hover:scale-105 border-2 border-white/50">
                View All Events
            </a>
        </div>
    </div>
</section>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
?>
