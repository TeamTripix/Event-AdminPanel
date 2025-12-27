<!-- Jodit CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jodit/3.24.9/jodit.min.css" />
<!-- Jodit JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jodit/3.24.9/jodit.min.js"></script>

<style>
    /* Custom Jodit styles for Rose Gold Theme */
    .jodit-container {
        border-color: #E8D5D1 !important;
        border-radius: 0.75rem !important;
        overflow: hidden;
        font-family: 'Roboto', sans-serif !important;
    }
    .jodit-toolbar {
        background: #FFF8F6 !important;
        border-bottom: 1px solid #E8D5D1 !important;
    }
    .jodit-workplace {
        background: white !important;
        min-height: 350px !important;
    }
    .jodit-status-bar {
        background: #FFF8F6 !important;
        border-top: 1px solid #E8D5D1 !important;
    }
</style>

<div class="space-y-8">
    <!-- Tabs Navigation -->
    <div class="flex border-b border-[#E8D5D1]">
        <button onclick="switchTab('compose')" id="tab-compose" class="px-6 py-3 font-medium text-sm text-[#B76E79] border-b-2 border-[#B76E79] transition-all">
            Compose Email
        </button>
        <button onclick="switchTab('subscribers')" id="tab-subscribers" class="px-6 py-3 font-medium text-sm text-gray-500 hover:text-gray-700 transition-all border-b-2 border-transparent">
            Subscribers (<?= count($subscribers) ?>)
        </button>
    </div>

    <!-- Compose Section -->
    <div id="section-compose" class="bg-white rounded-2xl shadow-sm border border-[#E8D5D1] overflow-hidden p-6 animate-in fade-in duration-300">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Create Newsletter</h3>
        <form id="send-form" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Subject Line</label>
                <input type="text" name="subject" required placeholder="Important Update for Our Community" 
                    class="w-full bg-white border border-[#E8D5D1] rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-[#B76E79] focus:outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Content</label>
                <textarea id="email-editor" name="message"></textarea>
            </div>
            
            <div class="flex justify-between items-center pt-4 border-t border-[#E8D5D1]">
                <p id="send-status" class="text-sm italic text-gray-500"></p>
                <button type="submit" id="send-button" class="bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] text-white px-8 py-3 rounded-xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    Send to All Subscribers
                </button>
            </div>
        </form>
    </div>

    <!-- Subscribers List Section (Unchanged logic) -->
    <div id="section-subscribers" class="hidden bg-white rounded-2xl shadow-sm border border-[#E8D5D1] overflow-hidden">
        <div class="p-6 border-b border-[#E8D5D1] flex justify-between items-center bg-gradient-to-r from-white to-[#FFF8F6]">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Subscriber List</h3>
                <p class="text-sm text-gray-500">Manage your newsletter audience</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#FFF8F6] text-gray-600 text-sm uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold">ID</th>
                        <th class="px-6 py-4 font-semibold">Email Address</th>
                        <th class="px-6 py-4 font-semibold text-right">Subscribed At</th>
                        <th class="px-6 py-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8D5D1]">
                    <?php if (empty($subscribers)): ?>
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-500 italic">
                                No subscribers found yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($subscribers as $sub): ?>
                            <tr class="hover:bg-[#FFF8F6]/50 transition-colors group">
                                <td class="px-6 py-4 text-sm text-gray-500">#<?= $sub['id'] ?></td>
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="mail" class="w-4 h-4 text-[#B76E79]"></i>
                                        <?= htmlspecialchars($sub['email']) ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 text-right">
                                    <?= date('M d, Y H:i', strtotime($sub['created_at'])) ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button onclick="deleteSubscriber(<?= $sub['id'] ?>)" class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Initialize Jodit
    console.log('Jodit check:', typeof Jodit);
    let editor;
    try {
        if (typeof Jodit !== 'undefined') {
            editor = new Jodit('#email-editor', {
                height: 400,
                placeholder: 'Write your newsletter content here...',
                toolbarButtonSize: 'middle',
                buttons: [
                    'bold', 'italic', 'underline', 'strikethrough', '|',
                    'font', 'fontsize', 'brush', 'paragraph', '|',
                    'align', 'ul', 'ol', '|',
                    'link', 'image', 'video', 'table', '|',
                    'hr', 'eraser', 'copyformat', '|',
                    'fullsize', 'selectall', 'print', 'about'
                ],
                uploader: {
                    insertImageAsBase64URI: true
                }
            });
            console.log('Jodit initialized successfully');
        } else {
            console.error('Jodit is still undefined');
        }
    } catch (e) {
        console.error('Error initializing Jodit:', e);
    }

    function switchTab(tab, updateHash = true) {
        document.getElementById('section-compose').classList.toggle('hidden', tab !== 'compose');
        document.getElementById('section-subscribers').classList.toggle('hidden', tab !== 'subscribers');
        
        const tabCompose = document.getElementById('tab-compose');
        const tabSubscribers = document.getElementById('tab-subscribers');
        
        if (tab === 'compose') {
            tabCompose.classList.add('text-[#B76E79]', 'border-[#B76E79]');
            tabCompose.classList.remove('text-gray-500', 'border-transparent');
            tabSubscribers.classList.remove('text-[#B76E79]', 'border-[#B76E79]');
            tabSubscribers.classList.add('text-gray-500', 'border-transparent');
        } else {
            tabSubscribers.classList.add('text-[#B76E79]', 'border-[#B76E79]');
            tabSubscribers.classList.remove('text-gray-500', 'border-transparent');
            tabCompose.classList.remove('text-[#B76E79]', 'border-[#B76E79]');
            tabCompose.classList.add('text-gray-500', 'border-transparent');
        }

        if (updateHash) {
            window.location.hash = tab;
        }
    }

    document.getElementById('send-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const form = e.target;
        const button = document.getElementById('send-button');
        const statusEl = document.getElementById('send-status');
        
        const subject = form.subject.value;
        const message = editor.value; // Get content from Jodit
        
        if (editor.value.trim().replace(/<[^>]*>?/gm, '').length === 0 && !editor.value.includes('<img')) {
            alert('Please enter a message content.');
            return;
        }

        if (!confirm('Are you sure you want to send this email to all subscribers?')) {
            return;
        }

        // UI State
        button.disabled = true;
        button.classList.add('opacity-50', 'cursor-not-allowed');
        statusEl.textContent = 'Sending emails... please wait.';
        statusEl.classList.remove('text-green-600', 'text-red-600');
        statusEl.classList.add('text-gray-500');

        try {
            const formData = new FormData();
            formData.append('subject', subject);
            formData.append('message', message);

            const response = await fetch('/admin/newsletters/send', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                statusEl.textContent = result.message;
                statusEl.classList.replace('text-gray-500', 'text-green-600');
                form.reset();
                editor.value = ''; // Clear Jodit
            } else {
                statusEl.textContent = result.message;
                statusEl.classList.replace('text-gray-500', 'text-red-600');
            }
        } catch (error) {
            statusEl.textContent = 'Error: Could not connect to the server.';
            statusEl.classList.replace('text-gray-500', 'text-red-600');
        } finally {
            button.disabled = false;
            button.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    });

    async function deleteSubscriber(id) {
        if (!confirm('Are you sure you want to remove this subscriber?')) {
            return;
        }

        try {
            const response = await fetch(`/admin/newsletters/delete/${id}`, {
                method: 'POST'
            });
            const result = await response.json();

            if (result.success) {
                // Ensure we reload and stay on the subscribers tab
                window.location.hash = 'subscribers';
                window.location.reload();
            } else {
                alert(result.message || 'Error deleting subscriber.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Could not connect to the server.');
        }
    }

    // Handle hash on load
    document.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash.replace('#', '');
        if (hash === 'subscribers' || hash === 'compose') {
            switchTab(hash, false);
        }
    });

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
