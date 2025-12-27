<?php
ob_start();
?>

<div class="bg-gray-50 py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center mb-16">
            <h1 class="text-4xl font-bold text-gray-900 mb-6">About IGC Shows</h1>
            <p class="text-xl text-gray-600">
                We are on a mission to connect people through live experiences.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-20">
            <div>
                <img src="/assets/hero-conference.jpg" alt="Our Team" class="rounded-2xl shadow-lg w-full">
            </div>
            <div class="space-y-6">
                <h2 class="text-3xl font-bold text-gray-900">Our Story</h2>
                <p class="text-gray-600 leading-relaxed">
                    Founded in 2024, IGC Shows started with a simple idea: make it easier for people to find and attend events they love. What began as a small project has grown into a global platform connecting millions of event-goers with organizers.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    We believe that shared experiences bring people together and create lasting memories. Whether it's a music festival, a tech conference, or a local art workshop, we're here to help you discover it.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="bg-white p-8 rounded-xl shadow-sm">
                <h3 class="text-4xl font-bold text-blue-600 mb-2">500+</h3>
                <p class="text-gray-600 font-medium">Events Hosted</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-sm">
                <h3 class="text-4xl font-bold text-blue-600 mb-2">50K+</h3>
                <p class="text-gray-600 font-medium">Happy Attendees</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-sm">
                <h3 class="text-4xl font-bold text-blue-600 mb-2">200+</h3>
                <p class="text-gray-600 font-medium">Partners</p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
?>
