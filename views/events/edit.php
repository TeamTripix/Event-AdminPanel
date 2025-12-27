<?php
$pageTitle = 'Edit Event';
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl border-2 border-[#E8D5D1] p-6 shadow-sm">
        <form action="/admin/events/update/<?php echo $event['id']; ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
            
            <!-- Basic Info -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800 pb-2 border-b-2 border-[#E8D5D1]">Basic Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Event Title</label>
                        <input type="text" name="title" required value="<?php echo htmlspecialchars($event['title']); ?>"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Event Type</label>
                        <select name="event_type" required
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                            <?php
                            $types = ['conference', 'workshop', 'seminar', 'meetup', 'concert', 'other'];
                            foreach ($types as $type) {
                                $selected = $event['event_type'] === $type ? 'selected' : '';
                                echo "<option value=\"$type\" $selected>" . ucfirst($type) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="4" required
                        class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all"><?php echo htmlspecialchars($event['description']); ?></textarea>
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
                            value="<?php echo htmlspecialchars($event['start_date'] ?? $event['date']); ?>"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">End Date</label>
                        <input type="date" name="end_date" id="end_date" required onchange="generateEventDays()" 
                            value="<?php echo htmlspecialchars($event['end_date'] ?? $event['date']); ?>"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">Default Start Time</label>
                        <input type="time" name="start_time" required onchange="generateEventDays()"
                            value="<?php echo htmlspecialchars($event['start_time'] ?? $event['time']); ?>"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700">Default End Time</label>
                        <input type="time" name="end_time" required onchange="generateEventDays()"
                            value="<?php echo htmlspecialchars($event['end_time'] ?? $event['time']); ?>"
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
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ticket Price ($)</label>
                        <input type="number" name="price" step="0.01" min="0" required value="<?php echo htmlspecialchars($event['price']); ?>"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Venue Name</label>
                        <input type="text" name="location" required value="<?php echo htmlspecialchars($event['location']); ?>" placeholder="e.g. Convention Center"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Thumbnail Image</label>
                        <input type="file" name="thumbnail" accept="image/png, image/jpeg"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gradient-to-r file:from-[#B76E79] file:to-[#D4A5A5] file:text-white hover:file:shadow-lg">
                        <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image. Accepted formats: JPEG, PNG</p>
                        <?php if (!empty($event['thumbnail'])): ?>
                            <div class="mt-2 text-xs text-gray-600">Current: <?php echo htmlspecialchars($event['thumbnail']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Full Address</label>
                        <textarea name="address" rows="2" required placeholder="123 Main St, City, Country"
                            class="w-full bg-white border-2 border-[#E8D5D1] rounded-lg px-4 py-2.5 text-gray-800 focus:ring-2 focus:ring-[#B76E79] focus:border-[#B76E79] outline-none transition-all"><?php echo htmlspecialchars($event['address']); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Booth Fees -->
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-2 border-b-2 border-[#E8D5D1]">
                    <h3 class="text-lg font-medium text-gray-800">Booth Fees</h3>
                    <button type="button" onclick="addBoothFee()"
                        class="px-3 py-1.5 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white text-sm rounded-lg transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add Booth Fee
                    </button>
                </div>
                <div id="booth-fees-container" class="space-y-4">
                    <?php if (isset($event['booth_fees']) && is_array($event['booth_fees'])): ?>
                        <?php foreach ($event['booth_fees'] as $index => $fee): ?>
                            <div class="border-2 border-[#E8D5D1] rounded-lg p-4 bg-[#FFF8F6] relative group" id="booth-fee-<?php echo $index; ?>">
                                <button type="button" onclick="removeElement('booth-fee-<?php echo $index; ?>')" 
                                    class="absolute top-4 right-4 text-red-500 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Booth Title</label>
                                        <input type="text" name="booth_fees[<?php echo $index; ?>][title]" required value="<?php echo htmlspecialchars($fee['title']); ?>"
                                            class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Price ($)</label>
                                        <input type="number" name="booth_fees[<?php echo $index; ?>][price]" required step="0.01" min="0" value="<?php echo htmlspecialchars($fee['price']); ?>"
                                            class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-xs text-gray-600 mb-1">Description</label>
                                    <input type="text" name="booth_fees[<?php echo $index; ?>][description]" required value="<?php echo htmlspecialchars($fee['description']); ?>"
                                            class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Included Features (Comma separated)</label>
                                    <?php 
                                    $features = isset($fee['included_features']) ? implode(', ', json_decode($fee['included_features'], true) ?? []) : '';
                                    ?>
                                    <input type="text" name="booth_fees[<?php echo $index; ?>][included_features]" value="<?php echo htmlspecialchars($features); ?>"
                                            class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
                                </div>
                                <div class="mt-3 flex items-center">
                                    <input type="checkbox" name="booth_fees[<?php echo $index; ?>][is_active]" value="1" <?php echo $fee['is_active'] ? 'checked' : ''; ?>
                                        class="w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79]">
                                    <label class="ml-2 text-xs text-gray-600">Active</label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <div class="space-y-4">
                <h3 class="text-lg font-medium text-gray-800 pb-2 border-b-2 border-[#E8D5D1]">Terms & Conditions</h3>

                <!-- Master Terms -->
                <?php if (!empty($masterTerms)): ?>
                <div class="bg-[#FFF8F6] p-4 rounded-lg border-2 border-[#E8D5D1] mb-4">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Library Terms (Select to include)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <?php 
                        $existingTermIds = array_map(function($t) { return $t['term_id']; }, $event['terms'] ?? []);
                        foreach ($masterTerms as $term): 
                        ?>
                        <label class="flex items-start p-2 rounded hover:bg-white cursor-pointer transition-colors">
                            <input type="checkbox" name="master_terms[]" value="<?= $term['id'] ?>" 
                                <?= in_array($term['id'], $existingTermIds) ? 'checked' : '' ?>
                                class="mt-1 w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79] focus:ring-blue-500">
                            <div class="ml-3">
                                <span class="block text-sm font-medium text-gray-800"><?= htmlspecialchars($term['name']) ?></span>
                                <span class="block text-xs text-gray-500 truncate max-w-xs"><?= htmlspecialchars($term['description']) ?></span>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="flex items-center justify-between pb-2 border-b-2 border-[#E8D5D1]">
                    <h3 class="text-lg font-medium text-gray-800">Custom Terms</h3>
                    <button type="button" onclick="addTerm()"
                        class="px-3 py-1.5 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white text-sm rounded-lg transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add Custom Term
                    </button>
                </div>
                <div id="terms-container" class="space-y-2">
                    <?php if (isset($event['terms']) && is_array($event['terms'])): ?>
                        <?php foreach ($event['terms'] as $index => $term): 
                            if (!empty($term['term_id'])) continue; 
                        ?>
                            <div class="flex items-center gap-2" id="term-<?php echo $index; ?>">
                                <input type="text" name="terms[]" required value="<?php echo htmlspecialchars($term['term_text']); ?>"
                                    class="flex-1 bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
                                <button type="button" onclick="removeElement('term-<?php echo $index; ?>')"
                                    class="text-red-500 hover:text-red-400 p-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Liabilities -->
            <div class="space-y-4">
                <h3 class="text-lg font-medium text-gray-800 pb-2 border-b-2 border-[#E8D5D1]">Liabilities & Waivers</h3>

                <!-- Master Liabilities -->
                <?php if (!empty($masterLiabilities)): ?>
                <div class="bg-[#FFF8F6] p-4 rounded-lg border-2 border-[#E8D5D1] mb-4">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Library Clauses (Select to include)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <?php 
                        $existingLiabIds = array_map(function($t) { return $t['liability_id']; }, $event['liabilities'] ?? []);
                        foreach ($masterLiabilities as $liab): 
                        ?>
                        <label class="flex items-start p-2 rounded hover:bg-white cursor-pointer transition-colors">
                            <input type="checkbox" name="master_liabilities[]" value="<?= $liab['id'] ?>" 
                                <?= in_array($liab['id'], $existingLiabIds) ? 'checked' : '' ?>
                                class="mt-1 w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79] focus:ring-blue-500">
                            <div class="ml-3">
                                <span class="block text-sm font-medium text-gray-800"><?= htmlspecialchars($liab['name']) ?></span>
                                <span class="block text-xs text-gray-600 truncate max-w-xs"><?= htmlspecialchars($liab['description']) ?></span>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="flex items-center justify-between pb-2 border-b-2 border-[#E8D5D1]">
                    <h3 class="text-lg font-medium text-gray-800">Custom Liability Clauses</h3>
                    <button type="button" onclick="addLiability()"
                        class="px-3 py-1.5 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-lg text-white text-sm rounded-lg transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add Custom Clause
                    </button>
                </div>
                <div id="liabilities-container" class="space-y-2">
                    <?php if (isset($event['liabilities']) && is_array($event['liabilities'])): ?>
                        <?php foreach ($event['liabilities'] as $index => $liab): 
                            if (!empty($liab['liability_id'])) continue; 
                        ?>
                            <div class="flex items-center gap-2" id="liability-<?php echo $index; ?>">
                                <input type="text" name="liabilities[]" required value="<?php echo htmlspecialchars($liab['liability_text']); ?>"
                                    class="flex-1 bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
                                <button type="button" onclick="removeElement('liability-<?php echo $index; ?>')"
                                    class="text-red-500 hover:text-red-400 p-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

             <!-- Status -->
             <div class="pt-4">
                <div class="flex items-center">
                    <input type="checkbox" id="is_active" name="is_active" value="1" <?php echo $event['is_active'] ? 'checked' : ''; ?>
                        class="w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79] focus:ring-blue-500">
                    <label for="is_active" class="ml-2 block text-sm text-gray-400">
                        Active Event (Visible to users)
                    </label>
                </div>
            </div>

            <div class="pt-6 flex items-center justify-end gap-4 border-t-2 border-[#E8D5D1]">
                <a href="/admin/events" class="px-6 py-2.5 text-sm font-semibold text-gray-700 hover:text-[#B76E79] transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:shadow-xl text-white text-sm font-medium rounded-lg transition-colors">
                    Update Event
                </button>
            </div>
        </form>
    </div>

<script>
let boothFeeIndex = <?php echo isset($event['booth_fees']) ? count($event['booth_fees']) : 0; ?>;
let termIndex = <?php echo isset($event['terms']) ? count($event['terms']) : 0; ?>;
let liabilityIndex = <?php echo isset($event['liabilities']) ? count($event['liabilities']) : 0; ?>;

// Selected days from PHP
const selectedDays = <?php echo json_encode($event['event_days'] ?? []); ?>;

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
        
        // Find existing data for this date
        let existing = null;
        if (Array.isArray(selectedDays)) {
            existing = selectedDays.find(d => (typeof d === 'string' ? d === dateStr : d.date === dateStr));
        }

        const isChecked = selectedDays.length === 0 || existing !== undefined;
        const startTime = (existing && existing.start_time) ? existing.start_time : defaultStartTime;
        const endTime = (existing && existing.end_time) ? existing.end_time : defaultEndTime;

        const displayDate = current.toLocaleDateString('en-US', { 
            weekday: 'short', 
            month: 'short', 
            day: 'numeric' 
        });

        const html = `
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center p-4 bg-white border-2 border-[#E8D5D1]/50 rounded-xl group hover:border-[#B76E79] hover:bg-[#FFF8F6] transition-all">
                <div class="col-span-4 flex items-center">
                    <div class="relative flex items-center">
                        <input type="checkbox" name="event_days[${index}][active]" value="1" ${isChecked ? 'checked' : ''}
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
                        <input type="time" name="event_days[${index}][start_time]" value="${startTime}"
                            class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-lg pl-9 pr-3 py-2 text-sm text-gray-700 focus:border-[#B76E79] outline-none transition-all">
                    </div>
                </div>
                <div class="col-span-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <input type="time" name="event_days[${index}][end_time]" value="${endTime}"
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

// Initial generation
generateEventDays();

function addBoothFee() {
    const container = document.getElementById('booth-fees-container');
    const index = boothFeeIndex++;
    
    const html = `
        <div class="border-2 border-[#E8D5D1] rounded-lg p-4 bg-[#FFF8F6] relative group" id="booth-fee-${index}">
            <button type="button" onclick="removeElement('booth-fee-${index}')" 
                class="absolute top-4 right-4 text-red-500 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Booth Title</label>
                    <input type="text" name="booth_fees[${index}][title]" required placeholder="Standard Booth"
                        class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Price ($)</label>
                    <input type="number" name="booth_fees[${index}][price]" required step="0.01" min="0" placeholder="0.00"
                        class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-xs text-gray-600 mb-1">Description</label>
                <input type="text" name="booth_fees[${index}][description]" required placeholder="Includes table and 2 chairs"
                        class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
            </div>
            <div>
                <label class="block text-xs text-gray-600 mb-1">Included Features (Comma separated)</label>
                <input type="text" name="booth_fees[${index}][included_features]" placeholder="Wi-Fi, Power Outlet, Lunch"
                        class="w-full bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
            </div>
             <div class="mt-3 flex items-center">
                <input type="checkbox" name="booth_fees[${index}][is_active]" value="1" checked
                    class="w-4 h-4 rounded border-[#E8D5D1] bg-white text-[#B76E79]">
                <label class="ml-2 text-xs text-gray-600">Active</label>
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
                class="flex-1 bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
            <button type="button" onclick="removeElement('term-${index}')"
                class="text-red-500 hover:text-red-400 p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
}

function addLiability() {
    const container = document.getElementById('liabilities-container');
    const index = liabilityIndex++;
    
    const html = `
        <div class="flex items-center gap-2" id="liability-${index}">
            <input type="text" name="liabilities[]" required placeholder="Enter custom liability clause"
                class="flex-1 bg-white border-2 border-[#E8D5D1] rounded px-3 py-2 text-sm text-gray-800 focus:border-[#B76E79] outline-none">
            <button type="button" onclick="removeElement('liability-${index}')"
                class="text-red-500 hover:text-red-400 p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
}

function removeElement(id) {
    document.getElementById(id).remove();
}
</script>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
