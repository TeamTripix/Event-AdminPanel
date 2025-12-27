<?php
ob_start();
?>

<div class="bg-white py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto text-center mb-16">
            <h1 class="text-4xl font-bold text-gray-900 mb-6">Contact Us</h1>
            <p class="text-xl text-gray-600">
                Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
            </p>
        </div>

        <div class="max-w-lg mx-auto bg-gray-50 rounded-2xl p-8 border border-gray-100">
            <form class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                    <input type="text" required class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all" placeholder="Your name">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" required class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all" placeholder="name@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="tel" required class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all" placeholder="+1 (555) 000-0000">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                    <textarea rows="4" required class="w-full bg-white border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all" placeholder="How can we help?"></textarea>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white font-semibold py-3 rounded-lg transition-all">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
?>
