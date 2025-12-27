<?php
ob_start();
?>

<div class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Event Calendar</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">Browse all upcoming events and plan your next experience.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Calendar Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-[#E8D5D1] p-6 lg:sticky lg:top-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-semibold text-gray-800" id="calendar-month-year"></h3>
                        <div class="flex gap-2">
                            <button id="prev-month" class="p-2 hover:bg-[#FFF8F6] rounded-full text-[#B76E79] transition-colors"><i data-lucide="chevron-left" class="w-5 h-5"></i></button>
                            <button id="next-month" class="p-2 hover:bg-[#FFF8F6] rounded-full text-[#B76E79] transition-colors"><i data-lucide="chevron-right" class="w-5 h-5"></i></button>
                        </div>
                    </div>
                    <div class="grid grid-cols-7 gap-2 text-center text-sm font-medium text-gray-500 mb-2">
                        <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                    </div>
                    <div id="calendar-grid" class="grid grid-cols-7 gap-2">
                        <!-- Days will be populated by JS -->
                    </div>
                    
                    <button id="view-all-btn" class="w-full mt-6 py-2.5 text-center border border-[#B76E79] text-[#B76E79] font-medium rounded-lg hover:bg-[#B76E79] hover:text-white transition-all hidden">
                        Clear Date Filter
                    </button>
                </div>
            </div>

            <!-- Event List -->
            <div class="lg:col-span-2">
                <div id="events-loader" class="text-center py-12">
                     <div class="animate-spin w-10 h-10 border-4 border-[#B76E79] border-t-transparent rounded-full mx-auto mb-4"></div>
                     <p class="text-gray-500">Loading events...</p>
                </div>

                <div id="events-container" class="grid grid-cols-1 md:grid-cols-2 gap-6 hidden">
                    <!-- Events populated via JS -->
                </div>

                <div id="no-events-msg" class="text-center py-12 hidden">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#FFF8F6] text-[#B76E79] mb-4">
                        <i data-lucide="calendar-off" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-800">No events found</h3>
                    <p class="text-gray-500 mt-2">Try selecting a different date or view all upcoming events.</p>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const calGrid = document.getElementById('calendar-grid');
                const calMonthTitle = document.getElementById('calendar-month-year');
                const calPrevBtn = document.getElementById('prev-month');
                const calNextBtn = document.getElementById('next-month');
                const calEventsList = document.getElementById('events-container');
                const calNoEvents = document.getElementById('no-events-msg');
                const calViewAllBtn = document.getElementById('view-all-btn');
                const calLoader = document.getElementById('events-loader');

                if (!calGrid || !calMonthTitle) {
                    console.error('Calendar elements not found');
                    return;
                }

                let calAllEvents = []; // Renamed from allEvents
                let calSelectedDate = null; // Renamed from selectedDateStr
                let calViewDate = new Date(); // Renamed from viewDate

                // Fetch events
                fetch('/api/events')
                    .then(response => response.json())
                    .then(data => {
                        calAllEvents = Array.isArray(data) ? data : []; // Use calAllEvents
                        calLoader?.classList.add('hidden'); // Null check for loader
                        renderFullCalendar(calViewDate); // Renamed function
                        renderFullEvents(calAllEvents); // Renamed function
                    })
                    .catch(error => {
                        console.error('Error fetching calendar events:', error);
                        calLoader.innerHTML = '<p class="text-red-500">Failed to load events. Please try again.</p>'; // Use calLoader
                        renderFullCalendar(calViewDate); // Still render calendar even if events fail
                    });

                function renderFullEvents(events) { // Renamed from renderEvents
                    if (!calEventsList) return;
                    try {
                        calEventsList.innerHTML = '';
                        if (!events || events.length === 0) {
                            calEventsList.classList.add('hidden');
                            calNoEvents?.classList.remove('hidden');
                            return;
                        }

                        calEventsList.classList.remove('hidden');
                        calNoEvents?.classList.add('hidden');
                        
                        if (!calSelectedDate) {
                            // Flat grid view (no date headers)
                            events.forEach(event => {
                                renderFullEventCard(event, calEventsList);
                            });
                        } else {
                            // Grouped/Filtered view for a specific date
                            const headerHtml = `
                                <div class="col-span-1 md:col-span-2 lg:col-span-3 mt-10 mb-6 sticky top-0 bg-[#FFF8F6]/90 backdrop-blur-md z-10 py-4">
                                    <div class="flex items-center gap-6">
                                        <h4 class="text-xs font-black text-[#B76E79] uppercase tracking-[0.3em] whitespace-nowrap bg-white px-6 py-2 rounded-2xl border border-[#E8D5D1] shadow-sm">
                                            ${new Date(calSelectedDate).toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' })}
                                        </h4>
                                        <div class="h-px flex-1 bg-gradient-to-r from-[#E8D5D1] to-transparent"></div>
                                    </div>
                                </div>
                            `;
                            calEventsList.insertAdjacentHTML('beforeend', headerHtml);
                            events.forEach(event => {
                                renderFullEventCard(event, calEventsList, calSelectedDate);
                            });
                        }

                        if (window.lucide) window.lucide.createIcons();
                    } catch (err) {
                        console.error('Error in renderFullEvents:', err);
                    }
                }

                function renderFullEventCard(event, container, dateStr = null) {
                    let thumb = event.thumbnail || '/assets/hero-concert.jpg';
                    if (thumb[0] !== '/' && !thumb.startsWith('http')) thumb = '/' + thumb;
                    
                    const daySpecific = dateStr && Array.isArray(event.event_days) ? event.event_days.find(d => d.date === dateStr) : null;
                    const timeDisplay = daySpecific 
                        ? `${formatCalTime(daySpecific.start_time)} - ${formatCalTime(daySpecific.end_time)}`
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

                function formatCalTime(t) { // Renamed from formatTime
                    if (!t) return 'TBA';
                    const parts = t.split(':');
                    if (parts.length < 2) return t;
                    const h = parseInt(parts[0]);
                    const m = parts[1];
                    const ampm = h >= 12 ? 'PM' : 'AM';
                    const h12 = h % 12 || 12;
                    return `${h12}:${m} ${ampm}`;
                }

                function renderFullCalendar(date) { // Renamed from renderCalendar
                    if (!calGrid || !calMonthTitle) return;
                    try {
                        const y = date.getFullYear();
                        const m = date.getMonth();
                        const first = new Date(y, m, 1);
                        const last = new Date(y, m + 1, 0);
                        const days = last.getDate();
                        const startDay = first.getDay();

                        calMonthTitle.textContent = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                        calGrid.innerHTML = '';

                        for (let i = 0; i < startDay; i++) {
                            calGrid.appendChild(document.createElement('div'));
                        }

                        for (let i = 1; i <= days; i++) {
                            const dStr = `${y}-${String(m + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                            const foundEvents = calAllEvents.filter(e => { // Use calAllEvents
                                const edays = Array.isArray(e.event_days) ? e.event_days : (e.event_days ? Object.values(e.event_days) : []);
                                if (edays.length > 0) return edays.some(d => d.date === dStr);
                                if (e.start_date && e.end_date) return dStr >= e.start_date && dStr <= e.end_date;
                                return e.date === dStr;
                            });

                            const cell = document.createElement('div');
                            cell.textContent = i;
                            let cls = 'relative h-14 flex items-center justify-center rounded-2xl text-lg font-medium cursor-pointer transition-all duration-300 ';
                            
                            if (calSelectedDate === dStr) { // Use calSelectedDate
                                cls += 'bg-[#B76E79] text-white shadow-xl shadow-[#B76E79]/30 scale-110 z-10';
                            } else if (foundEvents.length > 0) {
                                cls += 'bg-[#B76E79]/10 text-[#B76E79] font-bold hover:bg-[#B76E79]/20';
                            } else {
                                cls += 'text-gray-600 hover:bg-white hover:text-[#B76E79] hover:shadow-md';
                            }
                            
                            const today = new Date();
                            // Fix today highlighting: only apply if it's not the selected date
                            if (y === today.getFullYear() && m === today.getMonth() && i === today.getDate() && calSelectedDate !== dStr) {
                                cls += ' border-2 border-[#B76E79] text-[#B76E79]';
                            }

                            cell.className = cls;
                            cell.addEventListener('click', () => {
                                if (calSelectedDate === dStr) { // Use calSelectedDate
                                    calSelectedDate = null;
                                    renderFullCalendar(calViewDate); // Use calViewDate
                                    renderFullEvents(calAllEvents); // Use calAllEvents
                                    calViewAllBtn?.classList.add('hidden'); // Use calViewAllBtn
                                } else {
                                    calSelectedDate = dStr;
                                    renderFullCalendar(calViewDate); // Use calViewDate
                                    renderFullEvents(foundEvents);
                                    calViewAllBtn?.classList.remove('hidden'); // Use calViewAllBtn
                                }
                            });
                            calGrid.appendChild(cell);
                        }
                    } catch (err) {
                        console.error('Error in renderFullCalendar:', err);
                    }
                }

                calViewAllBtn?.addEventListener('click', () => { // Use calViewAllBtn
                    calSelectedDate = null;
                    renderFullCalendar(calViewDate);
                    renderFullEvents(calAllEvents);
                    calViewAllBtn.classList.add('hidden');
                });

                calPrevBtn?.addEventListener('click', () => { // Use calPrevBtn
                    calViewDate.setMonth(calViewDate.getMonth() - 1); // Use calViewDate
                    renderFullCalendar(calViewDate);
                });

                calNextBtn?.addEventListener('click', () => { // Use calNextBtn
                    calViewDate.setMonth(calViewDate.getMonth() + 1); // Use calViewDate
                    renderFullCalendar(calViewDate);
                });
            });
        </script>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
?>
