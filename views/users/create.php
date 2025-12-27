<?php
$pageTitle = 'Add New User';
ob_start();
?>

<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl border-2 border-[#E8D5D1] shadow-sm p-6">
        <form action="/admin/users/create" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                <input type="text" name="name" required
                    class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" required
                    class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required minlength="6"
                    class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                <select name="role" required
                    class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="pt-6 flex items-center justify-end gap-4 border-t-2 border-[#E8D5D1]">
                <a href="/admin/users" class="px-6 py-2.5 text-sm font-semibold text-gray-700 hover:text-white transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-xl text-white text-sm font-medium rounded-lg transition-colors">
                    Create User
                </button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
