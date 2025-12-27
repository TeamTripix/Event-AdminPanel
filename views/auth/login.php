<?php
// View only - controller handles logic
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin Panel</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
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
    </style>
</head>
<body class="bg-gradient-to-br from-[#FFF8F6] to-[#F5E6E8] text-gray-800 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md p-8 bg-white rounded-2xl shadow-2xl border-2 border-[#E8D5D1]">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] flex items-center justify-center shadow-lg">
                <span class="text-white font-bold text-2xl">E</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Admin Panel</h1>
            <p class="text-gray-600 mt-2">Sign in to your account</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-300 text-red-700 p-3 rounded-lg mb-4 text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/login" class="space-y-6">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" id="email" name="email" required 
                    class="w-full px-4 py-3 bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#B76E79] focus:border-transparent text-gray-800 placeholder-gray-400 transition-all"
                    placeholder="admin@example.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" id="password" name="password" required 
                    class="w-full px-4 py-3 bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#B76E79] focus:border-transparent text-gray-800 placeholder-gray-400 transition-all"
                    placeholder="••••••••">
            </div>

            <button type="submit" 
                class="w-full py-3 px-4 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white font-semibold rounded-lg transition-all duration-200 hover:scale-[1.02]">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>
