<?php
ob_start();
?>
<style>
    .calendar-container {
        background: linear-gradient(135deg, #FFF5F5 0%, #F5F9F7 100%);
        box-shadow: 0 20px 50px -12px rgba(196, 30, 58, 0.1);
        position: relative;
    }
    .calendar-container::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(#fff 1px, transparent 1px);
        background-size: 20px 20px;
        opacity: 0.5;
        pointer-events: none;
    }
    .calendar-day-selected {
        background: linear-gradient(135deg, #D4AF37 0%, #F2D472 100%) !important;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
        color: #165B33 !important;
        font-weight: 800 !important;
    }
    .calendar-day-event {
        position: relative;
    }
    .calendar-day-event::after {
        content: '';
        position: absolute;
        bottom: 6px;
        left: 50%;
        transform: translateX(-50%);
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #C41E3A;
        box-shadow: 0 0 5px rgba(196, 30, 58, 0.5);
    }
</style>

<!-- Hero Section -->
<section class="relative h-[600px] flex items-center justify-center overflow-hidden">
    <!-- Swiper Carousel -->
    <div class="swiper hero-swiper !absolute inset-0 w-full h-full">
        <div class="swiper-wrapper">
            <!-- Slide 1 -->
            <div class="swiper-slide w-full h-full">
                <img src="/assets/hero-concert.jpg" class="w-full h-full object-cover" alt="Elite Concerts">
                <div class="absolute inset-0 bg-gradient-to-t from-[#B76E79]/80 via-[#D4A5A5]/40 to-[#FFF8F6]/20"></div>
            </div>
            <!-- Slide 2 -->
            <div class="swiper-slide w-full h-full">
                <img src="/assets/hero-conference.jpg" class="w-full h-full object-cover" alt="Premium Conferences">
                <div class="absolute inset-0 bg-gradient-to-t from-[#B76E79]/80 via-[#D4A5A5]/40 to-[#FFF8F6]/20"></div>
            </div>
            <!-- Slide 3 -->
            <div class="swiper-slide w-full h-full">
                <img src="/assets/hero-exhibition.jpg" class="w-full h-full object-cover" alt="Grand Exhibitions">
                <div class="absolute inset-0 bg-gradient-to-t from-[#B76E79]/80 via-[#D4A5A5]/40 to-[#FFF8F6]/20"></div>
            </div>
        </div>
        
        <!-- Navigation Buttons -->
        <div class="swiper-button-prev !z-30 !text-white !w-12 !h-12 after:!text-xl bg-black/20 hover:bg-black/40 backdrop-blur-md rounded-full transition-all !left-8 cursor-pointer"></div>
        <div class="swiper-button-next !z-30 !text-white !w-12 !h-12 after:!text-xl bg-black/20 hover:bg-black/40 backdrop-blur-md rounded-full transition-all !right-8 cursor-pointer"></div>
    </div>
    
    <div class="relative z-10 container mx-auto px-4 text-center pointer-events-none">
        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight drop-shadow-lg pointer-events-auto">
            Elegant Events
        </h1>
        <p class="text-xl text-white/95 mb-8 max-w-2xl mx-auto drop-shadow-md pointer-events-auto">
            Experience unforgettable moments with refined elegance and timeless beauty.
        </p>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose IGC Shows?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">We create unforgettable experiences with elegance and sophistication.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="bg-gradient-to-br from-[#FFF8F6] to-white p-8 rounded-2xl shadow-sm border border-[#E8D5D1] text-center hover:shadow-lg transition-all">
                <div class="w-16 h-16 bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] text-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                    <i data-lucide="users" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Trusted Community</h3>
                <p class="text-gray-600">Join thousands of refined event-goers who value elegance and quality.</p>
            </div>
            
             <div class="bg-gradient-to-br from-[#FFF8F6] to-white p-8 rounded-2xl shadow-sm border border-[#E8D5D1] text-center hover:shadow-lg transition-all">
                <div class="w-16 h-16 bg-gradient-to-br from-[#D4A5A5] to-[#E8D5D1] text-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                    <i data-lucide="star" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Premium Events</h3>
                <p class="text-gray-600">Curated selection of sophisticated events for discerning guests.</p>
            </div>
            
             <div class="bg-gradient-to-br from-[#FFF8F6] to-white p-8 rounded-2xl shadow-sm border border-[#E8D5D1] text-center hover:shadow-lg transition-all">
                <div class="w-16 h-16 bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] text-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                    <i data-lucide="shield-check" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Secure Booking</h3>
                <p class="text-gray-600">Safe and seamless payment with white-glove service.</p>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="py-20 bg-[#FFF8F6]">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-4xl font-bold text-gray-800 mb-2">Upcoming Events</h2>
                <p class="text-gray-600">Discover elegant experiences.</p>
            </div>
            <button id="view-all-btn" class="text-[#B76E79] font-medium hover:text-[#D4A5A5] flex items-center hidden">
                View All <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
            </button>
        </div>
        
        <!-- Calendar Component -->
        <div class="mb-12 rounded-3xl border border-[#D4AF37]/30 p-8 calendar-container overflow-hidden">
            <div class="flex items-center justify-between mb-8 relative z-10">
                <h3 class="text-2xl font-black text-[#165B33] tracking-wide" id="calendar-month-year"></h3>
                <div class="flex gap-3">
                    <button id="prev-month" class="p-2.5 hover:bg-[#C41E3A]/10 rounded-full text-[#C41E3A] transition-all"><i data-lucide="chevron-left" class="w-6 h-6"></i></button>
                    <button id="next-month" class="p-2.5 hover:bg-[#C41E3A]/10 rounded-full text-[#C41E3A] transition-all"><i data-lucide="chevron-right" class="w-6 h-6"></i></button>
                </div>
            </div>
            <div class="grid grid-cols-7 gap-2 text-center text-sm font-medium text-gray-500 mb-2">
                <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
            </div>
            <div id="calendar-grid" class="grid grid-cols-7 gap-2">
                <!-- Days will be populated by JS -->
            </div>
        </div>

        <!-- Event List Container -->
        <div id="events-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Events populated via JS -->
        </div>

        <div id="no-events-msg" class="text-center py-12 hidden">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#FFF8F6] text-[#B76E79] mb-4">
                <i data-lucide="calendar-off" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-800">No events found</h3>
            <p class="text-gray-500 mt-2">Try selecting a different date or view all upcoming events.</p>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const homeGrid = document.getElementById('calendar-grid');
                const homeMonthTitle = document.getElementById('calendar-month-year');
                const homePrevBtn = document.getElementById('prev-month');
                const homeNextBtn = document.getElementById('next-month');
                const homeEventsList = document.getElementById('events-container');
                const homeNoEvents = document.getElementById('no-events-msg');
                const homeResetBtn = document.getElementById('view-all-btn');

                if (!homeGrid || !homeMonthTitle) {
                    console.error('Home calendar elements not found');
                    return;
                }

                let homeEvents = [];
                let homeSelectedDate = null;
                let homeViewDate = new Date();

                // Fetch events
                fetch('/api/events')
                    .then(response => response.json())
                    .then(data => {
                        homeEvents = Array.isArray(data) ? data : [];
                        renderHomeCalendar(homeViewDate);
                        renderHomeEvents(homeEvents.slice(0, 12));
                    })
                    .catch(error => {
                        console.error('Error fetching home events:', error);
                        renderHomeCalendar(homeViewDate); // Show empty calendar
                    });

                function renderHomeEvents(events) {
                    if (!homeEventsList) return;
                    try {
                        homeEventsList.innerHTML = '';
                        if (!events || events.length === 0) {
                            homeEventsList.classList.add('hidden');
                            homeNoEvents?.classList.remove('hidden');
                            return;
                        }

                        homeEventsList.classList.remove('hidden');
                        homeNoEvents?.classList.add('hidden');
                        
                        if (!homeSelectedDate) {
                            // Flat grid view (no date headers)
                            events.slice(0, 12).forEach(event => {
                                renderEventCard(event, homeEventsList);
                            });
                        } else {
                            // Grouped/Filtered view for a specific date
                            const headerHtml = `
                                <div class="col-span-1 md:col-span-2 lg:col-span-4 mt-6 mb-6">
                                    <div class="flex items-center gap-6">
                                        <h4 class="text-xs font-black text-[#B76E79] uppercase tracking-[0.3em] whitespace-nowrap bg-white px-6 py-2 rounded-2xl border border-[#E8D5D1] shadow-sm">
                                            ${new Date(homeSelectedDate).toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' })}
                                        </h4>
                                        <div class="h-px flex-1 bg-gradient-to-r from-[#E8D5D1] to-transparent"></div>
                                    </div>
                                </div>
                            `;
                            homeEventsList.insertAdjacentHTML('beforeend', headerHtml);
                            events.forEach(event => {
                                renderEventCard(event, homeEventsList, homeSelectedDate);
                            });
                        }

                        if (window.lucide) window.lucide.createIcons();
                    } catch (err) {
                        console.error('Error in renderHomeEvents:', err);
                    }
                }

                function renderEventCard(event, container, dateStr = null) {
                    let thumb = event.thumbnail || '/assets/hero-concert.jpg';
                    if (thumb[0] !== '/' && !thumb.startsWith('http')) thumb = '/' + thumb;
                    
                    const daySpecific = dateStr && Array.isArray(event.event_days) ? event.event_days.find(d => d.date === dateStr) : null;
                    const timeDisplay = daySpecific 
                        ? `${formatHomeTime(daySpecific.start_time)} - ${formatHomeTime(daySpecific.end_time)}`
                        : (event.start_time || event.time || 'TBA');

                    const eventHtml = `
                    <div class="group bg-white rounded-3xl border border-[#E8D5D1] overflow-hidden hover:shadow-2xl hover:border-[#B76E79] transition-all duration-500 flex flex-col h-full transform hover:-translate-y-1">
                        <div class="relative h-56 overflow-hidden">
                            <img src="${thumb}" alt="${event.title}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                            <div class="absolute top-5 right-5 bg-white/95 backdrop-blur-md px-4 py-1.5 rounded-2xl text-[10px] font-black text-[#B76E79] shadow-xl border border-[#E8D5D1]">
                                $${event.price}
                            </div>
                            <div class="absolute bottom-4 left-4">
                                <span class="px-3 py-1 bg-black/40 backdrop-blur-md text-white border border-white/20 rounded-full text-[9px] font-bold uppercase tracking-widest">
                                    ${event.event_type}
                                </span>
                            </div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center gap-2 mb-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-[#B76E79]"></i>
                                ${timeDisplay}
                            </div>
                            <h3 class="text-xl font-black text-gray-800 mb-3 group-hover:text-[#B76E79] transition-colors line-clamp-2 leading-tight">
                                ${event.title}
                            </h3>
                            <div class="flex items-center text-xs text-gray-400 mb-6 italic">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 mr-2 text-[#B76E79]"></i>
                                <span class="truncate">${event.location}</span>
                            </div>
                            <div class="mt-auto">
                                <a href="/events/${event.id}" class="group/btn relative flex items-center justify-center w-full py-4 bg-[#B76E79] hover:bg-[#A65D68] text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-2xl transition-all shadow-xl shadow-[#B76E79]/20">
                                    <span>Experience Details</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 ml-2 group-hover/btn:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>
                    </div>`;
                    container.insertAdjacentHTML('beforeend', eventHtml);
                }

                function formatHomeTime(t) {
                    if (!t) return 'TBA';
                    const parts = t.split(':');
                    if (parts.length < 2) return t;
                    const h = parseInt(parts[0]);
                    const m = parts[1];
                    const ampm = h >= 12 ? 'PM' : 'AM';
                    const h12 = h % 12 || 12;
                    return `${h12}:${m} ${ampm}`;
                }

                function renderHomeCalendar(date) {
                    if (!homeGrid || !homeMonthTitle) return;
                    try {
                        const y = date.getFullYear();
                        const m = date.getMonth();
                        const first = new Date(y, m, 1);
                        const last = new Date(y, m + 1, 0);
                        const days = last.getDate();
                        const startDay = first.getDay();

                        homeMonthTitle.textContent = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                        homeGrid.innerHTML = '';

                        for (let i = 0; i < startDay; i++) {
                            homeGrid.appendChild(document.createElement('div'));
                        }

                        for (let i = 1; i <= days; i++) {
                            const dStr = `${y}-${String(m + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                            const foundEvents = homeEvents.filter(e => {
                                const edays = Array.isArray(e.event_days) ? e.event_days : (e.event_days ? Object.values(e.event_days) : []);
                                if (edays.length > 0) return edays.some(d => d.date === dStr);
                                if (e.start_date && e.end_date) return dStr >= e.start_date && dStr <= e.end_date;
                                return e.date === dStr;
                            });

                            const cell = document.createElement('div');
                            cell.textContent = i;
                            let cls = 'relative h-10 flex items-center justify-center rounded-lg text-sm cursor-pointer transition-all duration-200 ';
                            
                            if (homeSelectedDate === dStr) {
                                cls += 'calendar-day-selected scale-110 z-10';
                            } else if (foundEvents.length > 0) {
                                cls += 'bg-[#165B33]/10 text-[#165B33] font-bold hover:bg-[#165B33]/20 calendar-day-event';
                            } else {
                                cls += 'text-gray-700 hover:bg-[#C41E3A]/5 hover:text-[#C41E3A]';
                            }
                            
                            const today = new Date();
                            if (y === today.getFullYear() && m === today.getMonth() && i === today.getDate() && homeSelectedDate !== dStr) {
                                cls += ' border border-[#B76E79] text-[#B76E79]';
                            }

                            cell.className = cls;
                            cell.addEventListener('click', () => {
                                if (homeSelectedDate === dStr) {
                                    homeSelectedDate = null;
                                    renderHomeCalendar(homeViewDate);
                                    renderHomeEvents(homeEvents.slice(0, 12));
                                    homeResetBtn?.classList.add('hidden');
                                } else {
                                    homeSelectedDate = dStr;
                                    renderHomeCalendar(homeViewDate);
                                    renderHomeEvents(foundEvents);
                                    homeResetBtn?.classList.remove('hidden');
                                }
                            });
                            homeGrid.appendChild(cell);
                        }
                    } catch (err) {
                        console.error('Error in renderHomeCalendar:', err);
                    }
                }

                homeResetBtn?.addEventListener('click', () => {
                    homeSelectedDate = null;
                    renderHomeCalendar(homeViewDate);
                    renderHomeEvents(homeEvents.slice(0, 12));
                    homeResetBtn.classList.add('hidden');
                });

                homePrevBtn?.addEventListener('click', () => {
                    homeViewDate.setMonth(homeViewDate.getMonth() - 1);
                    renderHomeCalendar(homeViewDate);
                });

                homeNextBtn?.addEventListener('click', () => {
                    homeViewDate.setMonth(homeViewDate.getMonth() + 1);
                    renderHomeCalendar(homeViewDate);
                });

                // Initialize Hero Carousel
                new Swiper('.hero-swiper', {
                    loop: true,
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    },
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    speed: 2500,
                });
            });
        </script>
        </div>
        

    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-gradient-to-br from-[#B76E79] to-[#D4A5A5] relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRjMC0yLjIxLTEuNzktNC00LTRzLTQgMS43OS00IDQgMS43OSA0IDQgNCA0LTEuNzkgNC00em0wLTE4YzAtMi4yMS0xLjc5LTQtNC00cy00IDEuNzktNCA0IDEuNzkgNCA0IDQgNC0xLjc5IDQtNHoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-20"></div>
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 drop-shadow-lg">Ready to Experience Elegance?</h2>
        <p class="text-xl text-white/95 mb-10 max-w-2xl mx-auto drop-shadow-md">
            Join our refined community and discover events that create timeless memories.
        </p>
        <div class="flex justify-center gap-4">
            <a href="/register" class="bg-white text-[#B76E79] px-8 py-3 rounded-full font-semibold transition-all hover:scale-105 hover:shadow-2xl">
                Get Started
            </a>
            <a href="/about" class="bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white px-8 py-3 rounded-full font-semibold transition-all hover:scale-105 border-2 border-white/50">
                Learn More
            </a>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
?>
