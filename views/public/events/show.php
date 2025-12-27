<?php
ob_start();
?>

<div class="bg-[#FFF8F6] min-h-screen py-10">
    <div class="container mx-auto px-4 max-w-6xl">
        
        <?php if (isset($_GET['booked']) && $_GET['booked'] === 'success'): ?>
        <div class="bg-green-100/50 border-2 border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-4 shadow-sm backdrop-blur-sm">
            <div class="w-10 h-10 bg-green-200 rounded-full flex items-center justify-center text-green-600">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
            <div>
                <strong class="block font-black text-lg">Booking Confirmed!</strong>
                <span class="text-sm opacity-80">Your spot has been secured. Check your email for details.</span>
            </div>
        </div>
        <?php elseif (isset($_GET['booked']) && $_GET['booked'] === 'error'): ?>
        <div class="bg-red-100/50 border-2 border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-4 shadow-sm backdrop-blur-sm">
            <div class="w-10 h-10 bg-red-200 rounded-full flex items-center justify-center text-red-600">
                <i data-lucide="alert-circle" class="w-6 h-6"></i>
            </div>
            <div>
                <strong class="block font-black text-lg">Booking Failed</strong>
                <span class="text-sm opacity-80">
                    <?= $_GET['message'] === 'missing_fields' ? 'Please fill in all required fields.' : 'Something went wrong. Please try again.' ?>
                </span>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Column: Event Details (8/12 width) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Image -->
                <div class="bg-white rounded-2xl shadow-sm border border-[#E8D5D1] overflow-hidden">
                    <div class="aspect-video relative">
                        <?php
                            $thumbnail = $event['thumbnail'] ?: '/assets/hero-concert.jpg';
                            if (!preg_match('/^(http|\/)/', $thumbnail)) {
                                $thumbnail = '/' . $thumbnail;
                            }
                        ?>
                        <img src="<?= htmlspecialchars($thumbnail) ?>" 
                             alt="<?= htmlspecialchars($event['title']) ?>" 
                             class="w-full h-full object-cover">
                    </div>
                </div>

                <!-- Main Info -->
                <div class="bg-white rounded-2xl shadow-sm border border-[#E8D5D1] p-8">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-800 mb-2"><?= htmlspecialchars($event['title']) ?></h1>
                            <div class="flex items-center gap-2">
                                <span class="bg-[#B76E79]/10 text-[#B76E79] px-3 py-1 rounded-full text-sm font-medium">
                                    <?= htmlspecialchars(ucfirst($event['event_type'])) ?>
                                </span>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-[#B76E79]">
                            $<?= number_format($event['price'], 2) ?>
                        </div>
                    </div>

                    <div class="prose max-w-none text-gray-600 mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">About this Event</h3>
                        <p class="whitespace-pre-line"><?= nl2br(htmlspecialchars($event['description'])) ?></p>
                    </div>

                <!-- Premium Event Schedule Section -->
                <div class="bg-white rounded-3xl shadow-xl shadow-[#E8D5D1]/20 border border-[#E8D5D1] overflow-hidden">
                    <div class="bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] p-6 text-white flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i data-lucide="calendar-check" class="w-7 h-7"></i>
                            <h3 class="text-xl font-bold tracking-tight">Event Schedule</h3>
                        </div>
                        <div class="hidden md:flex items-center gap-2 bg-white/20 px-4 py-1.5 rounded-full backdrop-blur-sm border border-white/30 text-xs font-semibold">
                            <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                            Multi-Day Coverage
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12">
                        <!-- Left Sidebar: Mini Calendar -->
                        <div class="lg:col-span-5 p-8 bg-[#FFF8F6]/30 border-b lg:border-b-0 lg:border-r border-[#E8D5D1]">
                            <div class="mb-6 flex items-center justify-between">
                                <h4 class="text-sm font-black text-gray-400 uppercase tracking-[0.2em]" id="calendar-month-year"></h4>
                                <div class="flex gap-2">
                                    <button type="button" onclick="changeMonth(-1)" class="w-8 h-8 flex items-center justify-center hover:bg-white rounded-xl text-[#B76E79] shadow-sm transition-all border border-[#E8D5D1]">
                                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button" onclick="changeMonth(1)" class="w-8 h-8 flex items-center justify-center hover:bg-white rounded-xl text-[#B76E79] shadow-sm transition-all border border-[#E8D5D1]">
                                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-7 gap-2 text-center text-[10px] font-bold text-gray-400 uppercase mb-4 px-2">
                                <div>S</div><div>M</div><div>T</div><div>W</div><div>T</div><div>F</div><div>S</div>
                            </div>
                            
                            <div id="mini-calendar-grid" class="grid grid-cols-7 gap-2 px-2">
                                <!-- Days will be populated by JS -->
                            </div>

                            <div class="mt-8 p-5 bg-white rounded-2xl border border-[#E8D5D1] shadow-sm shadow-[#E8D5D1]/10">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Today's Highlight</p>
                                <div class="flex items-center gap-4">
                                    <div id="today-box-date" class="w-12 h-12 bg-[#B76E79]/5 rounded-xl border-2 border-[#B76E79]/20 flex flex-col items-center justify-center">
                                        <span class="text-[10px] font-bold text-[#B76E79] leading-none uppercase"><?= date('M') ?></span>
                                        <span class="text-lg font-black text-[#B76E79] leading-none"><?= date('j') ?></span>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-bold text-gray-700"><?= date('l, F j') ?></p>
                                        <p class="text-[10px] text-gray-400"><?= date('Y') ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Area: Detailed Schedule List -->
                        <div class="lg:col-span-7 p-8">
                            <div class="flex items-center justify-between mb-8">
                                <h4 class="text-sm font-black text-gray-400 uppercase tracking-[0.2em]">Full Schedule Detail</h4>
                                <span class="text-[10px] font-bold text-gray-400"><?php echo count($event['event_days'] ?? []); ?> Active Days</span>
                            </div>

                            <div id="schedule-list" class="space-y-4 max-h-[440px] overflow-y-auto pr-2 custom-scrollbar">
                                <?php if (!empty($event['event_days'])): ?>
                                    <?php foreach ($event['event_days'] as $day): ?>
                                        <div class="group relative p-4 rounded-2xl bg-white border-2 border-[#E8D5D1]/50 hover:border-[#B76E79] hover:bg-[#FFF8F6] transition-all duration-300">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-4">
                                                    <div class="w-12 h-12 rounded-xl bg-[#B76E79]/10 text-[#B76E79] flex flex-col items-center justify-center border border-[#B76E79]/20 group-hover:scale-105 transition-transform">
                                                        <span class="text-[9px] font-bold uppercase"><?= date('M', strtotime($day['date'])) ?></span>
                                                        <span class="text-lg font-black leading-none"><?= date('j', strtotime($day['date'])) ?></span>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-bold text-gray-800"><?= date('l', strtotime($day['date'])) ?></p>
                                                        <p class="text-[10px] text-gray-500"><?= date('M j, Y', strtotime($day['date'])) ?></p>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="flex items-center gap-2 justify-end mb-1">
                                                        <i data-lucide="clock" class="w-3.5 h-3.5 text-[#B76E79]"></i>
                                                        <span class="text-xs font-black text-gray-800">
                                                            <?= date('h:i A', strtotime($day['start_time'])) ?> - <?= date('h:i A', strtotime($day['end_time'])) ?>
                                                        </span>
                                                    </div>
                                                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Active Session</p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-10">
                                        <div class="w-16 h-16 bg-[#FFF8F6] rounded-full flex items-center justify-center mx-auto mb-4 text-[#B76E79]/50">
                                            <i data-lucide="clock-alert" class="w-8 h-8"></i>
                                        </div>
                                        <p class="text-sm font-bold text-gray-500">No specific daily times configured.</p>
                                        <p class="text-[10px] text-gray-400">Global timing applies instead.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Location Footer -->
                    <div class="bg-gray-50 border-t border-[#E8D5D1] p-6 lg:p-8 flex flex-col lg:flex-row items-center gap-8 lg:justify-between">
                        <div class="flex items-center gap-5">
                            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-lg shadow-[#E8D5D1]/20 border border-[#E8D5D1] text-[#B76E79]">
                                <i data-lucide="map-pin" class="w-7 h-7"></i>
                            </div>
                            <div>
                                <h5 class="text-sm font-black text-gray-800 tracking-tight uppercase mb-1">Venue Location</h5>
                                <p class="text-xs text-gray-500 leading-relaxed max-w-sm">
                                    <span class="font-bold text-gray-700"><?= htmlspecialchars($event['location']) ?></span> • 
                                    <?= nl2br(htmlspecialchars($event['address'])) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 lg:pr-8 border-l border-gray-200 lg:pl-8">
                            <div class="text-right">
                                <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Main Event Time</h5>
                                <p class="text-sm font-black text-gray-800"><?= htmlspecialchars($event['time'] ?: $event['start_time']) ?></p>
                            </div>
                            <div class="w-px h-8 bg-gray-200"></div>
                            <div class="text-right">
                                <h5 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Duration</h5>
                                <p class="text-sm font-black text-gray-800">
                                    <?= date('M j', strtotime($event['start_date'] ?: $event['date'])) ?> - <?= date('M j', strtotime($event['end_date'] ?: $event['date'])) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Booking Sidebar (4/12 width) -->

    </div>
                <div class="lg:col-span-4">
                <div class="sticky top-8 space-y-6">
                    <!-- Booking Card -->
                    <div class="bg-white rounded-3xl shadow-xl shadow-[#E8D5D1]/30 border-2 border-[#E8D5D1] overflow-hidden">
                        <div class="bg-gradient-to-l from-[#B76E79] to-[#D4A5A5] p-6 text-white text-center">
                            <h3 class="text-xl font-bold">Secure Your Spot</h3>
                            <p class="text-xs text-white/80 mt-1">Limited availability remaining</p>
                        </div>

                        <form id="booking-form" action="/events/<?= $event['id'] ?>/pay" method="POST" class="p-6 space-y-6">
                            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                            <?php if (!empty($event['booth_fees'])): ?>
                            <div class="space-y-4">
                                <label class="block text-sm font-black text-gray-400 uppercase tracking-widest">Choose Booth Package</label>
                                <div class="space-y-3">
                                    <?php foreach ($event['booth_fees'] as $fee): ?>
                                    <label class="block relative cursor-pointer group">
                                        <input type="radio" name="booth_fee_id" value="<?= $fee['id'] ?>" class="peer sr-only" required>
                                        <div class="p-4 bg-white border-2 border-[#E8D5D1] rounded-2xl group-hover:border-[#B76E79] peer-checked:border-[#B76E79] peer-checked:bg-[#FFF8F6] transition-all duration-300">
                                            <div class="flex justify-between items-start mb-1">
                                                <span class="text-sm font-bold text-gray-800 group-hover:text-[#B76E79] transition-colors"><?= htmlspecialchars($fee['title']) ?></span>
                                                <span class="text-sm font-black text-[#B76E79]">$<?= number_format($fee['price'], 0) ?></span>
                                            </div>
                                            <p class="text-[10px] text-gray-500 line-clamp-1"><?= htmlspecialchars($fee['description']) ?></p>
                                        </div>
                                        <div class="absolute top-2 right-2 hidden peer-checked:block text-[#B76E79]">
                                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                        </div>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($event['event_days']) && count($event['event_days']) > 1): ?>
                                <?php foreach ($event['event_days'] as $day): ?>
                                    <input type="hidden" name="selected_days[]" value="<?= $day['date'] ?>">
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <div class="space-y-4">
                                <label class="block text-sm font-black text-gray-400 uppercase tracking-widest">Attendee Details</label>
                                <div class="space-y-3">
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                                            <i data-lucide="user" class="w-4 h-4"></i>
                                        </div>
                                        <input type="text" name="attendee_name" id="attendee_name" required placeholder="Full Name" 
                                               class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-xl pl-10 pr-4 py-3 text-sm text-gray-800 focus:border-[#B76E79] outline-none transition-all placeholder:text-gray-400">
                                    </div>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                                            <i data-lucide="mail" class="w-4 h-4"></i>
                                        </div>
                                        <input type="email" name="attendee_email" id="attendee_email" required placeholder="Email Address" 
                                               class="w-full bg-[#FFF8F6] border-2 border-[#E8D5D1] rounded-xl pl-10 pr-4 py-3 text-sm text-gray-800 focus:border-[#B76E79] outline-none transition-all placeholder:text-gray-400">
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Breakup -->
                            <div class="bg-[#FFF8F6] rounded-2xl border-2 border-[#E8D5D1] p-5 space-y-3">
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Payment Summary</label>
                                <div class="flex justify-between text-xs text-gray-600">
                                    <span>Event Base Price</span>
                                    <span class="font-bold text-gray-800">$<?= number_format($event['price'], 2) ?></span>
                                </div>
                                <div id="booth-fee-breakup" class="hidden justify-between text-xs text-gray-600">
                                    <span id="booth-title">Selected Booth</span>
                                    <span class="font-bold text-gray-800">+$<span id="booth-price">0.00</span></span>
                                </div>
                                <div class="pt-3 border-t border-[#E8D5D1] flex justify-between items-center">
                                    <span class="text-sm font-black text-gray-800 uppercase tracking-tight">Total Amount</span>
                                    <span class="text-xl font-black text-[#B76E79]">$<span id="total-price-display"><?= number_format($event['price'], 2) ?></span></span>
                                </div>
                            </div>

                                <button type="submit" id="pay-now-btn" class="w-full bg-gradient-to-r from-[#B76E79] to-[#D4A5A5] hover:from-[#a05a64] hover:to-[#c18d8d] text-white font-bold py-4 rounded-2xl shadow-lg shadow-[#B76E79]/30 transition-all duration-300 flex items-center justify-center gap-2 group mb-4">
                                    Pay Now
                                    <i data-lucide="credit-card" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                </button>
                            </div>

                            <div id="booking-loading" class="hidden text-center py-4">
                                <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-[#B76E79] border-t-transparent"></div>
                                <p class="text-xs text-[#B76E79] mt-2 font-bold">Verifying payment and securing your spot...</p>
                            </div>

                            <p class="text-[10px] text-center text-gray-400 mt-4 leading-relaxed">
                                By confirming your booking, you agree to the event <br>
                                <a href="#" class="text-[#B76E79] font-bold hover:underline">Terms & Conditions</a>
                            </p>
                        </form>
                    </div>

                    <!-- Trust Badge -->
                    <div class="p-4 bg-[#FFF8F6] rounded-2xl border-2 border-[#E8D5D1] flex items-center gap-4">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#B76E79] shadow-sm">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <p class="text-[10px] text-gray-500 font-medium">
                            Secure payment & <br> instant confirmation
                        </p>
                    </div>
                </div>
            </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Event Data from PHP
    const eventDays = <?= json_encode($event['event_days'] ?? []) ?>;
    const firstDateStr = '<?= $event['start_date'] ?: $event['date'] ?>';

    const grid = document.getElementById('mini-calendar-grid');
    const monthYearLabel = document.getElementById('calendar-month-year');

    let viewDate = new Date(firstDateStr);

    function renderCalendar() {
        const year = viewDate.getFullYear();
        const month = viewDate.getMonth();
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const startDayOfWeek = firstDay.getDay();
        const daysInMonth = lastDay.getDate();

        monthYearLabel.textContent = viewDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        grid.innerHTML = '';

        // Empty cells before month starts
        for (let i = 0; i < startDayOfWeek; i++) {
            grid.appendChild(document.createElement('div'));
        }

        for (let i = 1; i <= daysInMonth; i++) {
            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
            const isEventDay = eventDays.some(d => d.date === dateStr);
            const isToday = new Date().toISOString().split('T')[0] === dateStr;
            
            const cell = document.createElement('div');
            cell.textContent = i;
            
            let classes = 'h-9 flex items-center justify-center rounded-xl text-xs transition-all duration-300 ';
            
            if (isEventDay) {
                classes += 'bg-[#B76E79] text-white font-bold shadow-lg shadow-[#B76E79]/30 ring-2 ring-white ring-inset scale-105';
            } else if (isToday) {
                classes += 'bg-white border-2 border-[#B76E79]/20 text-[#B76E79] font-bold';
            } else {
                classes += 'text-gray-400 hover:bg-[#FFF8F6] hover:text-[#B76E79]';
            }

            cell.className = classes;
            grid.appendChild(cell);
        }
    }

    window.changeMonth = (delta) => {
        viewDate.setMonth(viewDate.getMonth() + delta);
        renderCalendar();
    };

    renderCalendar();

    // Price Calculation Logic
    const basePrice = <?= (float)$event['price'] ?>;
    const boothFees = <?= json_encode($event['booth_fees'] ?? []) ?>;
    
    function updateTotalPrice() {
        let total = basePrice;
        const selectedBoothId = document.querySelector('input[name="booth_fee_id"]:checked')?.value;
        const breakup = document.getElementById('booth-fee-breakup');
        
        if (selectedBoothId) {
            const booth = boothFees.find(f => f.id == selectedBoothId);
            if (booth) {
                const price = parseFloat(booth.price);
                total += price;
                document.getElementById('booth-title').textContent = booth.title;
                document.getElementById('booth-price').textContent = price.toFixed(2);
                breakup.classList.remove('hidden');
                breakup.classList.add('flex');
            }
        } else {
            breakup.classList.add('hidden');
            breakup.classList.remove('flex');
        }
        
        document.getElementById('total-price-display').textContent = total.toFixed(2);
        return total;
    }

    document.querySelectorAll('input[name="booth_fee_id"]').forEach(input => {
        input.addEventListener('change', updateTotalPrice);
    });

    updateTotalPrice();
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/public.php';
?>
