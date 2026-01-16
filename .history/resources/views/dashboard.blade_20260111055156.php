<script>
const blockedDates = @json($blockedDates);

document.addEventListener('DOMContentLoaded', function () {
    let appointmentModal = null;
    let statusModal = null;

    // Philippine holidays
    const phHolidaysPattern = {
        '01-01': { title: '🔔 New Year', color: '#dc3545' },
        '02-25': { title: 'EDSA', color: '#ff6b6b' },
        '04-09': { title: 'Kagitingan', color: '#dc3545' },
        '05-01': { title: 'Labor Day', color: '#dc3545' },
        '06-12': { title: '🇵🇭 Independence', color: '#007bff' },
        '11-01': { title: 'All Saints', color: '#ffc107' },
        '11-02': { title: 'All Souls', color: '#ffc107' },
        '12-24': { title: 'Xmas Eve', color: '#28a745' },
        '12-25': { title: '🎄 Christmas', color: '#28a745' },
        '12-30': { title: 'Rizal Day', color: '#dc3545' },
        '12-31': { title: 'NYE', color: '#6f42c1' }
    };

    // Show status modal if session exists
    @if(session('appointment_status'))
        statusModal = new bootstrap.Modal(document.getElementById('appointmentStatusModal'));
        statusModal.show();
    @endif

    // --- FullCalendar ---
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 520,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        dayMaxEvents: true,

        datesSet: function(info) {
            const start = info.start;
            const end = info.end;

            // Remove previous events to prevent duplication
            if (calendar.holidayEventSource) calendar.holidayEventSource.remove();
            calendar.getEvents().forEach(e => { if(e.extendedProps.isBlocked) e.remove(); });

            // Blocked dates
            blockedDates.forEach(date => {
                calendar.addEvent({
                    title: 'Blocked',
                    start: date,
                    allDay: true,
                    display: 'background',
                    backgroundColor: '#dc3545',
                    textColor: 'white',
                    extendedProps: { isBlocked: true }
                });
            });

            // Holidays
            const holidays = generateHolidays(start, end);
            calendar.holidayEventSource = calendar.addEventSource(holidays);
        },

        dateClick: function(info) {
            const dateStr = info.dateStr;
            if (blockedDates.includes(dateStr)) {
                alert('⚠️ This date is blocked and unavailable.');
                return;
            }

            const monthDay = dateStr.slice(5);
            const holiday = phHolidaysPattern[monthDay];
            if (holiday) {
                if (confirm(`⚠️ ${holiday.title}\n\nPhilippine holiday. Book anyway?`)) {
                    openBookingModal(info);
                }
            } else {
                openBookingModal(info);
            }
        }
    });

    calendar.render();

    // Generate holiday events
    function generateHolidays(start, end) {
        const holidays = [];
        const current = new Date(start);
        const endDate = new Date(end);
        while (current <= endDate) {
            const year = current.getFullYear();
            const month = String(current.getMonth() + 1).padStart(2, '0');
            const day = String(current.getDate()).padStart(2, '0');
            const monthDay = `${month}-${day}`;

            if (phHolidaysPattern[monthDay]) {
                const h = phHolidaysPattern[monthDay];
                holidays.push({
                    title: h.title,
                    start: `${year}-${monthDay}`,
                    backgroundColor: h.color,
                    textColor: 'white',
                    classNames: ['fc-holiday'],
                    extendedProps: { isHoliday: true }
                });
            }
            current.setDate(current.getDate() + 1);
        }
        return holidays;
    }

    // Booking modal
    function openBookingModal(info) {
        document.getElementById('selectedDate').value = info.dateStr;
        document.getElementById('modalDate').textContent = info.dateStr;

        fetch(`/appointments/booked/${info.dateStr}`)
            .then(res => res.json())
            .then(data => {
                const timeSelect = document.getElementById('timeSelect');
                timeSelect.innerHTML = '<option value="">-- Select Time --</option>';
                const times = ['8:00 AM','9:00 AM','10:00 AM','11:00 AM','1:00 PM','2:00 PM','3:00 PM','4:00 PM','5:00 PM'];
                times.forEach(time => {
                    const opt = document.createElement('option');
                    opt.value = time;
                    opt.textContent = data.bookedTimes.includes(time) ? `${time} (Booked)` : time;
                    opt.disabled = data.bookedTimes.includes(time);
                    timeSelect.appendChild(opt);
                });
                showModal();
            })
            .catch(e => { console.error(e); alert('Error loading slots.'); });
    }

    function showModal() {
        const modalEl = document.getElementById('appointmentModal');
        if (appointmentModal) appointmentModal.dispose();
        appointmentModal = new bootstrap.Modal(modalEl, { backdrop: true, keyboard: true });
        appointmentModal.show();
    }

    // Update modal
    const updateModalEl = document.getElementById('updateModal');
    updateModalEl.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        document.getElementById('updateTitle').textContent = button.getAttribute('data-title');
        document.getElementById('updateContent').textContent = button.getAttribute('data-content');
        document.getElementById('updateDate').textContent = button.getAttribute('data-date');
    });

    window.addEventListener('beforeunload', () => {
        if (appointmentModal) appointmentModal.dispose();
        if (statusModal) statusModal.dispose();
    });
});
</script>
