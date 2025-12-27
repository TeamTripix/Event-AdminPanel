<?php
$pageTitle = 'Create New Event';
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl border-2 border-[#E8D5D1] p-8 shadow-sm">
        <form action="/admin/events/create" method="POST" enctype="multipart/form-data" class="space-y-8">
            
            <!-- Basic Info -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 pb-3 border-b-2 border-[#E8D5D1]">Basic Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Title</label>
                        <input type="text" name="title" required
                            class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Type</label>
                        <select name="event_type" required
                            class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-transparent transition-all">
                            <option value="conference">Conference</option>
                            <option value="workshop">Workshop</option>
                            <option value="seminar">Seminar</option>
                            <option value="meetup">Meetup</option>
                            <option value="concert">Concert</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="4" required
                        class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-transparent transition-all"></textarea>
                </div>
            </div>

            <!-- Date & Timing -->
            <div class="bg-[#FFF8F6] rounded-xl border-2 border-[#E8D5D1] p-6 shadow-sm space-y-6">
                <div class="flex items-center gap-3 pb-3 border-b-2 border-[#E8D5D1]">
                    <div class="p-2 bg-[#B76E79] rounded-lg text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Event Schedule</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">Start Date</label>
                        <input type="date" name="start_date" id="start_date" required onchange="generateEventDays()"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">End Date</label>
                        <input type="date" name="end_date" id="end_date" required onchange="generateEventDays()"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">Global Start Time</label>
                        <input type="time" name="start_time" required onchange="generateEventDays()"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">Global End Time</label>
                        <input type="time" name="end_time" required onchange="generateEventDays()"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                </div>

                <!-- Generated Days -->
                <div id="event-days-section" class="hidden space-y-4 pt-4 border-t-2 border-[#E8D5D1]/50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-gray-800">Configure Specific Days</span>
                            <span class="px-2 py-0.5 bg-[#E8D5D1] text-[#B76E79] text-[10px] font-black uppercase rounded-full">Multi-Day</span>
                        </div>
                        <div class="flex gap-4">
                            <button type="button" onclick="selectAllDays(true)" class="text-xs text-[#B76E79] hover:text-[#9e5a64] font-bold transition-colors">Select All</button>
                            <button type="button" onclick="selectAllDays(false)" class="text-xs text-gray-400 hover:text-gray-600 font-bold transition-colors">Deselect All</button>
                        </div>
                    </div>

                    <!-- Header for days -->
                    <div class="hidden md:grid md:grid-cols-12 gap-4 px-4 py-2 bg-[#E8D5D1]/30 rounded-lg text-[10px] font-bold uppercase tracking-widest text-gray-500">
                        <div class="col-span-4">Date</div>
                        <div class="col-span-4 pl-9">Start Time</div>
                        <div class="col-span-4 pl-9">End Time</div>
                    </div>

                    <div id="days-container" class="space-y-2 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                        <!-- Days will be generated by JS -->
                    </div>
                </div>
            </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ticket Price ($)</label>
                        <input type="number" name="price" step="0.01" min="0" required
                            class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-transparent transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Venue Name</label>
                        <input type="text" name="location" required placeholder="e.g. Convention Center"
                            class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-transparent transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Thumbnail Image</label>
                        <input type="file" name="thumbnail" required accept="image/png, image/jpeg"
                            class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-transparent transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gradient-to-r file:from-[#B76E79] file:to-[#D4A5A5] file:text-white hover:file:shadow-lg">
                        <p class="text-xs text-gray-500 mt-1">Accepted formats: JPEG, PNG</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Address</label>
                        <textarea name="address" rows="2" required placeholder="123 Main St, City, Country"
                            class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-transparent transition-all"></textarea>
                    </div>
                </div>
            </div>

            <!-- Booth Fees -->
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b-2 border-[#E8D5D1]">
                    <h3 class="text-lg font-semibold text-gray-800">Booth Fees</h3>
                    <button type="button" onclick="addBoothFee()"
                        class="px-4 py-2 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white text-sm rounded-lg transition-all flex items-center font-medium">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add Booth Fee
                    </button>
                </div>
                <div id="booth-fees-container" class="space-y-4">
                    <!-- Dynamic Booth Fees will appear here -->
                </div>
            </div>

            <!-- Terms & Conditions -->
            <div class="space-y-4">
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 pb-3 border-b-2 border-[#E8D5D1]">Terms & Conditions</h3>
                
                <!-- Master Terms -->
                <?php if (!empty($masterTerms)): ?>
                <div class="bg-[#FFF8F6] p-4 rounded-lg border-2 border-[#E8D5D1] mb-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Library Terms</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <?php foreach ($masterTerms as $term): ?>
                        <label class="flex items-start p-2 rounded hover:bg-white cursor-pointer transition-colors">
                            <input type="checkbox" name="master_terms[]" value="<?= $term['id'] ?>"
                                class="mt-1 w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79] focus:ring-[#B76E79]">
                            <div class="ml-3">
                                <span class="block text-sm font-medium text-gray-800"><?= htmlspecialchars($term['name']) ?></span>
                                <span class="block text-xs text-gray-600 truncate max-w-xs"><?= htmlspecialchars($term['description']) ?></span>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="flex items-center justify-between pb-3 border-b-2 border-[#E8D5D1]">
                    <h3 class="text-lg font-semibold text-gray-800">Custom Terms</h3>
                    <button type="button" onclick="addTerm()"
                        class="px-4 py-2 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white text-sm rounded-lg transition-all flex items-center font-medium">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add Custom Term
                    </button>
                </div>
                <div id="terms-container" class="space-y-2">
                    <div class="text-sm text-gray-500 italic" id="no-terms-msg">No custom terms added.</div>
                </div>
            </div>

            <!-- Liabilities -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 pb-3 border-b-2 border-[#E8D5D1]">Liabilities & Waivers</h3>
                
                <!-- Master Liabilities -->
                <?php if (!empty($masterLiabilities)): ?>
                <div class="bg-[#FFF8F6] p-4 rounded-lg border-2 border-[#E8D5D1] mb-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Library Clauses</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <?php foreach ($masterLiabilities as $liab): ?>
                        <label class="flex items-start p-2 rounded hover:bg-white cursor-pointer transition-colors">
                            <input type="checkbox" name="master_liabilities[]" value="<?= $liab['id'] ?>"
                                class="mt-1 w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79] focus:ring-[#B76E79]">
                            <div class="ml-3">
                                <span class="block text-sm font-medium text-gray-800"><?= htmlspecialchars($liab['name']) ?></span>
                                <span class="block text-xs text-gray-600 truncate max-w-xs"><?= htmlspecialchars($liab['description']) ?></span>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="flex items-center justify-between pb-3 border-b-2 border-[#E8D5D1]">
                    <h3 class="text-lg font-semibold text-gray-800">Custom Liability Clauses</h3>
                    <button type="button" onclick="addLiability()"
                        class="px-4 py-2 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white text-sm rounded-lg transition-all flex items-center font-medium">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add Custom Clause
                    </button>
                </div>
                <div id="liabilities-container" class="space-y-2">
                    <div class="text-sm text-gray-500 italic" id="no-liabilities-msg">No custom liability clauses added.</div>
                </div>

             <!-- Status -->
             <div class="pt-4">
                <div class="flex items-center">
                    <input type="checkbox" id="is_active" name="is_active" value="1" checked
                        class="w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79] focus:ring-[#B76E79]">
                    <label for="is_active" class="ml-2 block text-sm text-gray-700">
                        Active Event (Visible to users)
                    </label>
                </div>
            </div>

            <div class="pt-6 flex items-center justify-end gap-4 border-t-2 border-[#E8D5D1]">
                <a href="/admin/events" class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:text-[#B76E79] transition-colors">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white text-sm font-semibold rounded-lg transition-all">
                    Create Event
                </button>
            </div>
        </form>
    </div>

<script>
let boothFeeIndex = 0;
let termIndex = 0;
let liabilityIndex = 0;

function generateEventDays() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const section = document.getElementById('event-days-section');
    const container = document.getElementById('days-container');

    if (!startDate || !endDate) {
        section.classList.add('hidden');
        return;
    }

    const start = new Date(startDate);
    const end = new Date(endDate);

    if (end < start) {
        section.classList.add('hidden');
        return;
    }

    section.classList.remove('hidden');
    container.innerHTML = '';

    const defaultStartTime = document.querySelector('input[name="start_time"]').value || '09:00';
    const defaultEndTime = document.querySelector('input[name="end_time"]').value || '17:00';

    let current = new Date(start);
    let index = 0;
    while (current <= end) {
        const dateStr = current.toISOString().split('T')[0];
        const displayDate = current.toLocaleDateString('en-US', { 
            weekday: 'short', 
            month: 'short', 
            day: 'numeric' 
        });

        const html = `
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center p-4 bg-white border-2 border-[#E8D5D1]/50 rounded-xl group hover:border-[#B76E79] hover:bg-[#FFF8F6] transition-all">
                <div class="col-span-4 flex items-center">
                    <div class="relative flex items-center">
                        <input type="checkbox" name="event_days[${index}][active]" value="1" checked
                            class="w-5 h-5 rounded-md border-[#E8D5D1] bg-white text-[#B76E79] focus:ring-[#B76E79] transition-all cursor-pointer">
                    </div>
                    <input type="hidden" name="event_days[${index}][date]" value="${dateStr}">
                    <div class="ml-4">
                        <span class="block text-sm font-bold text-gray-700 group-hover:text-[#B76E79] transition-colors">${displayDate}</span>
                        <span class="block text-[10px] text-gray-400 font-medium">${dateStr}</span>
                    </div>
                </div>
                <div class="col-span-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <input type="time" name="event_days[${index}][start_time]" value="${defaultStartTime}"
                            class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg pl-9 pr-3 py-2 text-sm text-gray-700 focus:border-[#B76E79] outline-none transition-all">
                    </div>
                </div>
                <div class="col-span-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <input type="time" name="event_days[${index}][end_time]" value="${defaultEndTime}"
                            class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg pl-9 pr-3 py-2 text-sm text-gray-700 focus:border-[#B76E79] outline-none transition-all">
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        current.setDate(current.getDate() + 1);
        index++;
    }
}

function selectAllDays(selected) {
    const checkboxes = document.querySelectorAll('input[name^="event_days"][name$="[active]"]');
    checkboxes.forEach(cb => cb.checked = selected);
}

// Add initial term
// addTerm();

function addBoothFee() {
    const container = document.getElementById('booth-fees-container');
    const index = boothFeeIndex++;
    
    const html = `
        <div class="border-2 border-[#E8D5D1] rounded-lg p-4 bg-[#FFF8F6] relative group" id="booth-fee-${index}">
            <button type="button" onclick="removeElement('booth-fee-${index}')" 
                class="absolute top-4 right-4 text-red-600 hover:text-red-700 opacity-0 group-hover:opacity-100 transition-opacity">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Booth Title</label>
                    <input type="text" name="booth_fees[${index}][title]" required placeholder="Standard Booth"
                        class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] focus:ring-2 focus:ring-[#B76E79] outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Price ($)</label>
                    <input type="number" name="booth_fees[${index}][price]" required step="0.01" min="0" placeholder="0.00"
                        class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] focus:ring-2 focus:ring-[#B76E79] outline-none">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-xs text-gray-600 mb-1">Description</label>
                <input type="text" name="booth_fees[${index}][description]" required placeholder="Includes table and 2 chairs"
                        class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] focus:ring-2 focus:ring-[#B76E79] outline-none">
            </div>
            <div>
                <label class="block text-xs text-gray-600 mb-1">Included Features (Comma separated)</label>
                <input type="text" name="booth_fees[${index}][included_features]" placeholder="Wi-Fi, Power Outlet, Lunch"
                        class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] focus:ring-2 focus:ring-[#B76E79] outline-none">
            </div>
             <div class="mt-3 flex items-center">
                <input type="checkbox" name="booth_fees[${index}][is_active]" value="1" checked
                    class="w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79]">
                <label class="ml-2 text-xs text-gray-700">Active</label>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
}

function addTerm() {
    const container = document.getElementById('terms-container');
    const index = termIndex++;
    
    const html = `
        <div class="flex items-center gap-2" id="term-${index}">
            <input type="text" name="terms[]" required placeholder="Enter custom term or condition"
                class="flex-1 bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] focus:ring-2 focus:ring-[#B76E79] outline-none">
            <button type="button" onclick="removeElement('term-${index}', 'no-terms-msg', 'terms-container')"
                class="text-red-600 hover:text-red-700 p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    `;
    
    document.getElementById('no-terms-msg').style.display = 'none';
    container.insertAdjacentHTML('beforeend', html);
}

function addLiability() {
    const container = document.getElementById('liabilities-container');
    const index = liabilityIndex++;
    
    const html = `
        <div class="flex items-center gap-2" id="liability-${index}">
            <input type="text" name="liabilities[]" required placeholder="Enter custom liability clause"
                class="flex-1 bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] focus:ring-2 focus:ring-[#B76E79] outline-none">
            <button type="button" onclick="removeElement('liability-${index}', 'no-liabilities-msg', 'liabilities-container')"
                class="text-red-600 hover:text-red-700 p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    `;
    
    document.getElementById('no-liabilities-msg').style.display = 'none';
    container.insertAdjacentHTML('beforeend', html);
}

function removeElement(id, emptyMsgId = null, containerId = null) {
    document.getElementById(id).remove();
    
    if (emptyMsgId && containerId) {
        const container = document.getElementById(containerId);
        // Check if there are any input containers left (ignoring the empty message div)
        // This is a rough check, ideally we check for children with class 'flex'
        if (container.querySelectorAll('.flex').length === 0) {
            document.getElementById(emptyMsgId).style.display = 'block';
        }
    }
}
</script>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
