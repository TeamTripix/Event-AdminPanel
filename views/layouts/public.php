<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IGC Shows - Discover Amazing Events</title>
    <meta name="description" content="Find and book tickets for conferences, exhibitions, concerts, workshops and more. Browse events by date, location, and category." />
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');
        body { font-family: 'Roboto', sans-serif; }
        h1, h2, h3 { font-family: 'Roboto', sans-serif; }
        :root {
            --rose-gold: #B76E79;
            --rose-light: #D4A5A5;
            --rose-bg: #FFF8F6;
            --rose-accent: #E8D5D1;
        }
        /* Prevent layout shift from scrollbar */
        html {
            overflow-y: scroll;
            scrollbar-gutter: stable;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#FFF8F6] text-gray-800">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 w-full z-50 bg-white/95 backdrop-blur-md border-b border-[#E8D5D1] shadow-sm">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between max-w-full">
            <a href="/" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] flex items-center justify-center shadow-md">
                    <span class="text-white font-bold text-lg">I</span>
                </div>
                <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-[#B76E79] to-[#D4A5A5]">
                    IGC Shows
                </span>
            </a>

            <div class="hidden md:flex items-center gap-8">
                <a href="/" class="text-sm font-medium text-gray-700 hover:text-[#B76E79] transition-colors">Home</a>
                <a href="/calendar" class="text-sm font-medium text-gray-700 hover:text-[#B76E79] transition-colors">Calendar</a>
                <a href="/virtual-tour" class="text-sm font-medium text-gray-700 hover:text-[#B76E79] transition-colors">Virtual Tour</a>
                <a href="/about" class="text-sm font-medium text-gray-700 hover:text-[#B76E79] transition-colors">About</a>
                <a href="/contact" class="text-sm font-medium text-gray-700 hover:text-[#B76E79] transition-colors">Contact</a>
            </div>

            <div class="flex items-center gap-4">
                <a href="/login" class="text-sm font-medium text-gray-700 hover:text-[#B76E79] transition-colors">
                    Log in
                </a>
                <a href="/register" class="px-5 py-2 rounded-full bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] text-white text-sm font-medium hover:shadow-lg transition-all">
                    Sign up
                </a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-1 pt-16">
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-[#F5E6E8] to-[#E8D5D1] py-12 text-gray-700">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-lg">I</span>
                        </div>
                        <span class="text-xl font-bold text-gray-800">IGC Shows</span>
                    </div>
                    <p class="text-sm text-gray-600">
                        Connecting people with unforgettable experiences across the globe.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-semibold text-gray-800 mb-4">Discover</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-[#B76E79] transition-colors">Concerts</a></li>
                        <li><a href="#" class="hover:text-[#B76E79] transition-colors">Conferences</a></li>
                        <li><a href="#" class="hover:text-[#B76E79] transition-colors">Exhibitions</a></li>
                        <li><a href="#" class="hover:text-[#B76E79] transition-colors">Workshops</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800 mb-4">Company</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/about" class="hover:text-[#B76E79] transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-[#B76E79] transition-colors">Careers</a></li>
                        <li><a href="#" class="hover:text-[#B76E79] transition-colors">Blog</a></li>
                        <li><a href="/contact" class="hover:text-[#B76E79] transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800 mb-4">Newsletter</h4>
                    <p class="text-sm text-gray-600 mb-4">Subscribe to get the latest event updates.</p>
                    <form id="newsletter-form" class="flex gap-2">
                        <input type="email" id="newsletter-email" name="email" placeholder="Enter your email" required class="bg-white border border-[#E8D5D1] rounded-lg px-4 py-2 text-sm w-full focus:ring-2 focus:ring-[#B76E79] text-gray-800">
                        <button type="submit" class="bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white px-4 py-2 rounded-lg text-sm font-medium transition-all whitespace-nowrap">
                            Subscribe
                        </button>
                    </form>
                    <p id="newsletter-message" class="text-xs mt-2 hidden"></p>
                </div>
            </div>
            
            <div class="pt-8 border-t border-[#D4A5A5]/30 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-600">
                <p>&copy; 2024 IGC Shows. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-[#B76E79] transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-[#B76E79] transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        lucide.createIcons();

        // Newsletter subscription AJAX
        document.getElementById('newsletter-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const emailInput = document.getElementById('newsletter-email');
            const messageEl = document.getElementById('newsletter-message');
            const button = form.querySelector('button');
            
            const email = emailInput.value;
            
            // UI State
            button.disabled = true;
            button.classList.add('opacity-50', 'cursor-not-allowed');
            messageEl.classList.remove('hidden', 'text-green-600', 'text-red-600');
            messageEl.classList.add('text-gray-600');
            messageEl.textContent = 'Subscribing...';

            try {
                const formData = new FormData();
                formData.append('email', email);

                const response = await fetch('/newsletter/subscribe', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                messageEl.textContent = result.message;
                if (result.success) {
                    messageEl.classList.replace('text-gray-600', 'text-green-600');
                    emailInput.value = '';
                } else {
                    messageEl.classList.replace('text-gray-600', 'text-red-600');
                }
            } catch (error) {
                messageEl.textContent = 'Error: Could not connect to the server.';
                messageEl.classList.replace('text-gray-600', 'text-red-600');
            } finally {
                button.disabled = false;
                button.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        });
    </script>
</body>
</html>
