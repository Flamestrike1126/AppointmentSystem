<x-app-layout>

  <!-- CALENDAR CARD -->
  <div class="ui-card">
    <div class="ui-card__head">
      <div>
        <div class="ui-eyebrow">Appointments</div>
        <h2 class="ui-title">Appointment Calendar</h2>
        <p class="ui-subtitle">Pick a date to continue your booking.</p>
      </div>
    </div>

    <div id="calendar" class="ui-calendar"></div>
  </div>

  <!-- APPOINTMENT FORM MODAL -->
  <div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content ui-modal">
        <form id="appointmentForm">
          @csrf

          <div class="modal-header ui-modal__header">
            <button type="button" class="ui-navbtn" data-bs-dismiss="modal" aria-label="Back">‹</button>
            <div class="ui-topbar__title">Enter Patient Details</div>
            <div style="width:34px;"></div>
          </div>

          <div class="modal-body ui-modal__body ui-sheet">
            <input type="hidden" name="date" id="selectedDate">

            <!-- header/date/doctor row -->
            <div class="ui-summary">
              <div class="ui-summary__row">
                <div class="ui-summary__left">
                  <div class="ui-summary__subline" id="modalDate"></div>
                  <div class="ui-summary__doc">
                    <div class="ui-avatar">
                      <span class="ui-avatar__dot"></span>
                    </div>
                    <div class="ui-doctor__meta">
                      <div class="ui-doctor__name">Dra. Charina</div>
                      <div class="ui-doctor__spec">Eye Examination</div>
                    </div>
                  </div>
                </div>

                <div class="ui-summary__right">
                  <div class="ui-pill" id="summaryTimePill">Select time</div>
                </div>
              </div>

              <div class="ui-summary__hint">
                <span class="ui-dot"></span>
                <span>{{ $slotsLeft ?? 10 }} available slots</span>
              </div>
            </div>

            <!-- SECTION -->
            <div class="ui-section">
              <div class="ui-field">
                <label class="ui-field__label">Choose Time</label>
                <select class="form-select ui-input" name="Time" id="timeSelect" required>
                  <option value="">Loading...</option>
                </select>
              </div>

              <div class="ui-field">
                <label class="ui-field__label">Email Address</label>
                <input type="email" class="form-control ui-input" value="{{ Auth::user()->email ?? '' }}" readonly>
              </div>

              <div class="ui-field">
                <label class="ui-field__label">Phone Number</label>
                <input
                  type="text"
                  class="form-control ui-input"
                  name="contact_number"
                  value="{{ Auth::user()->contact_number ?? '' }}"
                  required
                  placeholder="09xx xxx xxxx"
                >
              </div>
            </div>

            <!-- SERVICES -->
            <div class="ui-section">
              <div class="ui-section__title">Services</div>

              <div class="ui-services--plain">
                @forelse($services ?? [] as $service)
                  <label class="ui-rowpick">
                    <input class="ui-rowpick__check" type="checkbox" name="services[]" value="{{ $service->service_id }}">
                    <span class="ui-rowpick__main">
                      <span class="ui-rowpick__label">{{ $service->service_name }}</span>
                      <span class="ui-rowpick__value">₱{{ $service->price }}</span>
                    </span>
                  </label>
                @empty
                  <label class="ui-rowpick">
                    <input class="ui-rowpick__check" type="checkbox" name="services[]" value="1" checked>
                    <span class="ui-rowpick__main">
                      <span class="ui-rowpick__label">Eye Examination</span>
                      <span class="ui-rowpick__value">₱350</span>
                    </span>
                  </label>
                @endforelse
              </div>
            </div>

            <!-- NOTES -->
            <div class="ui-section">
              <div class="ui-field">
                <label class="ui-field__label">Medical History</label>
                <textarea class="form-control ui-input" name="notes" rows="2" placeholder="Any notes for the clinic?"></textarea>
              </div>
            </div>
          </div>

          <div class="modal-footer ui-modal__footer">
            <button type="button" class="btn btn-light ui-btn ui-btn--ghost" data-bs-dismiss="modal">Back</button>
            <button type="button" id="confirmStep1" class="btn btn-primary ui-btn ui-btn--primary">
              Next
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ✅ PAYMENT MODAL (PAYMONGO CHECKOUT) -->
  <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content ui-modal">

        <div class="modal-header ui-modal__header">
          <button type="button" class="ui-navbtn" onclick="goBackToAppointment()" aria-label="Back">‹</button>
          <div class="ui-topbar__title">Payment Details</div>
          <div style="width:34px;"></div>
        </div>

        <div class="modal-body ui-modal__body ui-sheet">
          <!-- HIDDEN FIELDS (sent to backend to create checkout session) -->
          <input type="hidden" id="payment_date">
          <input type="hidden" id="payment_Time">
          <input type="hidden" id="payment_contact_number">
          <input type="hidden" id="payment_services">
          <input type="hidden" id="payment_notes">

          <!-- top block -->
          <div class="ui-summary">
            <div class="ui-summary__row">
              <div class="ui-summary__left">
                <div class="ui-summary__subline">
                  <span id="paymentDateText"></span>, <span id="paymentTimeText"></span>
                </div>

                <div class="ui-summary__doc">
                  <div class="ui-avatar">
                    <span class="ui-avatar__dot"></span>
                  </div>
                  <div class="ui-doctor__meta">
                    <div class="ui-doctor__name">Dra. Charina</div>
                    <div class="ui-doctor__spec">Eye Examination</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="ui-amountrow">
              <div class="ui-amountrow__label">Reservation Fee</div>
              <div class="ui-amountrow__value">₱50.00</div>
            </div>
          </div>

          <!-- Payment method (GCash only) -->
          <div class="ui-section">
            <div class="ui-section__title">Payment Method</div>

            <div class="ui-methodrow">
              <div class="ui-methodrow__left">
                <div class="ui-gcash-badge">GCash</div>
                <div class="ui-methodrow__text">GCash (PayMongo)</div>
              </div>
              <div class="ui-methodrow__chev">›</div>
            </div>

            <div class="ui-help" style="margin-top:10px;">
              You will be redirected to PayMongo Checkout to pay via GCash.
            </div>
          </div>
        </div>

        <div class="modal-footer ui-modal__footer">
          <button type="button" class="btn btn-light ui-btn ui-btn--ghost" onclick="goBackToAppointment()">Back</button>

          <!-- ✅ PAYMONGO BUTTON -->
          <button type="button" class="btn btn-success ui-btn ui-btn--success" id="payWithGcashBtn">
            Pay ₱50 via GCash
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- ✅ THEME -->
  <style>
    :root{
      --bg:#ffffff;
      --text:#111827;
      --muted:#6b7280;
      --border: rgba(17, 24, 39, .10);

      --blue:#2563eb;
      --blue2:#1d4ed8;

      --green:#16a34a;
      --green2:#15803d;

      --radius: 18px;
      --radius2: 14px;

      --shadow: 0 16px 38px rgba(2, 6, 23, .08);
      --shadowSm: 0 8px 18px rgba(2, 6, 23, .06);
    }

    body, .modal-content, .fc, .btn, .form-control, .form-select, label {
      font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "SF Pro Display", "Helvetica Neue", Arial, system-ui, sans-serif;
      color: var(--text);
      font-weight: 400;
      letter-spacing: 0;
    }

    .ui-card{
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 18px;
    }
    .ui-card__head{ padding: 4px 6px 14px; }
    .ui-eyebrow{
      font-size: .76rem;
      color: var(--muted);
      text-transform: uppercase;
      font-weight: 500;
      letter-spacing: .12px;
    }
    .ui-title{
      margin: 6px 0 0;
      font-size: 1.15rem;
      font-weight: 500;
      letter-spacing: -.15px;
    }
    .ui-subtitle{
      margin: 6px 0 0;
      font-size: .95rem;
      color: var(--muted);
      font-weight: 400;
    }

    .ui-calendar{
      background: #fff;
      border: 1px solid var(--border);
      border-radius: var(--radius2);
      padding: 12px;
      box-shadow: var(--shadowSm);
      min-height: 520px;
    }

    .fc-theme-standard td, .fc-theme-standard th{ border:none !important; }
    .fc .fc-toolbar-title{
      font-size: 1.02rem !important;
      font-weight: 500 !important;
    }
    .fc .fc-button{
      background: rgba(17, 24, 39, .04) !important;
      border: 1px solid var(--border) !important;
      border-radius: 999px !important;
      padding: 7px 12px !important;
      color: var(--text) !important;
      font-weight: 500 !important;
      box-shadow: none !important;
    }
    .fc .fc-button:hover{ background: rgba(17, 24, 39, .07) !important; }
    .fc .fc-button-primary:not(:disabled).fc-button-active{
      background: var(--blue) !important;
      border-color: rgba(37,99,235,.25) !important;
      color: #fff !important;
    }
    .fc .fc-col-header-cell-cushion{
      font-size: .78rem;
      font-weight: 500;
      color: var(--muted);
      text-decoration:none !important;
    }
    .fc .fc-daygrid-day-frame{ padding: 6px; }
    .fc .fc-daygrid-day{
      border-radius: 14px;
      transition: background .18s ease, transform .18s ease;
    }
    .fc .fc-daygrid-day:hover{
      background: rgba(37, 99, 235, .06);
      transform: translateY(-1px);
      cursor: pointer;
    }
    .fc .fc-daygrid-day-number{
      font-size: .82rem;
      font-weight: 500;
      color: var(--text);
    }
    .fc .fc-day-today{
      outline: 2px solid rgba(37, 99, 235, .22);
      outline-offset: -2px;
      background: #fff !important;
    }
    .fc-day-past{ opacity: .45; }
    .fc-blocked{
      background: rgba(239, 68, 68, .10) !important;
      color: #ef4444 !important;
      cursor: not-allowed !important;
    }
    .fc-blocked .fc-daygrid-day-number{ color:#ef4444 !important; }
    .fc-holiday{ background: rgba(245, 158, 11, .10) !important; }

    .ui-modal{
      border-radius: var(--radius) !important;
      border: 1px solid var(--border) !important;
      box-shadow: var(--shadow) !important;
      overflow: hidden;
    }
    .ui-modal__header{
      padding: 12px 14px !important;
      border-bottom: 1px solid var(--border) !important;
      background:#fff !important;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:10px;
    }
    .ui-topbar__title{
      font-size: .98rem;
      font-weight: 500;
      letter-spacing: -.1px;
    }
    .ui-navbtn{
      width: 34px;
      height: 34px;
      border-radius: 999px;
      border: 1px solid var(--border);
      background: rgba(17, 24, 39, .03);
      color: var(--text);
      font-size: 1.2rem;
      line-height: 1;
      display:flex;
      align-items:center;
      justify-content:center;
    }

    .ui-modal__body{ padding: 14px !important; background:#fff !important; }
    .ui-modal__footer{
      padding: 12px 14px !important;
      border-top: 1px solid var(--border) !important;
      background:#fff !important;
    }

    .ui-input{
      border-radius: 14px !important;
      border: 1px solid var(--border) !important;
      padding: 10px 12px !important;
      font-weight: 400 !important;
    }
    .ui-input:focus{
      border-color: rgba(37, 99, 235, .30) !important;
      box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10) !important;
    }
    .ui-help{
      margin-top: 6px;
      font-size: .82rem;
      color: var(--muted);
    }

    .ui-btn{
      border-radius: 14px !important;
      padding: 10px 14px !important;
      font-weight: 500 !important;
    }
    .ui-btn--ghost{
      background: rgba(17, 24, 39, .04) !important;
      border: 1px solid var(--border) !important;
      color: var(--text) !important;
    }
    .ui-btn--primary{ background: var(--blue) !important; border-color: var(--blue) !important; }
    .ui-btn--primary:hover{ background: var(--blue2) !important; border-color: var(--blue2) !important; }
    .ui-btn--outline{ border-radius: 14px !important; padding: 10px 14px !important; font-weight: 500 !important; }
    .ui-btn--success{ background: var(--green) !important; border-color: var(--green) !important; font-weight: 500 !important; }
    .ui-btn--success:hover{ background: var(--green2) !important; border-color: var(--green2) !important; }

    .ui-summary{
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 12px;
      box-shadow: var(--shadowSm);
      margin-bottom: 12px;
      background:#fff;
    }
    .ui-summary__row{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap:12px;
    }
    .ui-summary__subline{
      font-size: .86rem;
      color: var(--muted);
      font-weight: 400;
      margin-bottom: 10px;
    }
    .ui-summary__doc{
      display:flex;
      align-items:center;
      gap:10px;
    }

    .ui-pill{
      display:inline-flex;
      align-items:center;
      padding: 6px 10px;
      border-radius: 999px;
      border: 1px solid rgba(17, 24, 39, .10);
      background: rgba(17, 24, 39, .03);
      font-size: .85rem;
      color: var(--text);
      font-weight: 500;
      white-space:nowrap;
    }

    .ui-avatar{
      width: 38px;
      height: 38px;
      border-radius: 999px;
      background: rgba(17, 24, 39, .06);
      border: 1px solid rgba(17, 24, 39, .10);
      display:flex;
      align-items:center;
      justify-content:center;
      position:relative;
    }
    .ui-avatar__dot{
      width: 10px;
      height: 10px;
      border-radius:999px;
      background: rgba(37,99,235,.55);
      display:block;
    }

    .ui-doctor__name{
      font-size: .92rem;
      font-weight: 500;
      line-height: 1.1;
    }
    .ui-doctor__spec{
      font-size: .80rem;
      color: var(--muted);
      margin-top: 2px;
      font-weight: 400;
    }

    .ui-summary__hint{
      margin-top: 10px;
      display:flex;
      align-items:center;
      gap:8px;
      font-size: .84rem;
      color: var(--muted);
      font-weight: 400;
    }
    .ui-dot{
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: rgba(37,99,235,.75);
      display:inline-block;
    }

    .ui-amountrow{
      margin-top: 12px;
      padding-top: 12px;
      border-top: 1px solid var(--border);
      display:flex;
      align-items:center;
      justify-content:space-between;
      font-size: .92rem;
    }
    .ui-amountrow__label{ color: var(--muted); font-weight: 400; }
    .ui-amountrow__value{ font-weight: 500; }

    .ui-section{
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 12px;
      margin-bottom: 12px;
      background:#fff;
      box-shadow: var(--shadowSm);
    }
    .ui-section__title{
      font-size: .78rem;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: .12px;
      font-weight: 500;
      margin-bottom: 10px;
    }

    .ui-field{ margin-bottom: 12px; }
    .ui-field:last-child{ margin-bottom: 0; }
    .ui-field__label{
      font-size: .86rem;
      font-weight: 500;
      margin-bottom: 6px;
      display:block;
      color: var(--text);
    }

    .ui-services--plain{ display:grid; gap:8px; }
    .ui-rowpick{
      display:flex;
      align-items:center;
      gap:10px;
      padding: 12px;
      border: 1px solid var(--border);
      border-radius: 14px;
      background: rgba(17, 24, 39, .02);
      cursor:pointer;
      user-select:none;
    }
    .ui-rowpick:hover{ background: rgba(37, 99, 235, .04); border-color: rgba(37, 99, 235, .14); }
    .ui-rowpick__check{ margin-top: 1px; }
    .ui-rowpick__main{
      display:flex;
      justify-content:space-between;
      width:100%;
      gap:12px;
    }
    .ui-rowpick__label{ font-weight: 500; }
    .ui-rowpick__value{ color: var(--muted); font-weight: 400; }

    .ui-methodrow{
      display:flex;
      align-items:center;
      justify-content:space-between;
      padding: 12px;
      border: 1px solid var(--border);
      border-radius: 14px;
      background: rgba(17, 24, 39, .02);
    }
    .ui-methodrow__left{
      display:flex;
      align-items:center;
      gap:10px;
    }
    .ui-gcash-badge{
      font-size: .78rem;
      padding: 6px 10px;
      border-radius: 999px;
      border: 1px solid rgba(37,99,235,.18);
      background: rgba(37,99,235,.08);
      color: rgba(37,99,235,.95);
      font-weight: 500;
    }
    .ui-methodrow__text{
      font-size: .92rem;
      font-weight: 500;
    }
    .ui-methodrow__chev{ color: var(--muted); font-size: 1.25rem; line-height: 1; }

    /* compact modal mode */
    .ui-modal__body { padding: 10px !important; }
    .ui-summary { padding: 10px !important; margin-bottom: 8px !important; }
    .ui-section { padding: 10px !important; margin-bottom: 8px !important; }
    .ui-field { margin-bottom: 8px !important; }
    .ui-input { padding: 8px 10px !important; font-size: 0.88rem !important; }
    .ui-field__label { font-size: 0.8rem !important; margin-bottom: 4px !important; }
    .ui-doctor__name { font-size: 0.85rem !important; }
    .ui-doctor__spec { font-size: 0.75rem !important; }
    .ui-pill { padding: 4px 8px !important; font-size: 0.78rem !important; }
    .ui-btn { padding: 8px 12px !important; font-size: 0.88rem !important; }

    .modal-dialog { max-height: 90vh !important; }
    .modal-body { overflow-y: auto; max-height: 75vh !important; }
  </style>

  <!-- SCRIPTS -->
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.js"></script>

  <script>
    const blockedDates = @json($blockedDates ?? []);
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

    document.addEventListener('DOMContentLoaded', function () {
      let appointmentModal = null;

      // Calendar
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

        dayCellDidMount: function(info) {
          try {
            const dateStr = [
              info.date.getFullYear(),
              String(info.date.getMonth() + 1).padStart(2, '0'),
              String(info.date.getDate()).padStart(2, '0')
            ].join('-');

            if (blockedDates.includes(dateStr)) {
              info.el.classList.add('fc-blocked');
              info.el.style.pointerEvents = 'none';
              info.el.title = 'Date unavailable - Admin blocked';

              const dayNumEl = info.el.querySelector('.fc-daygrid-day-number');
              if (dayNumEl) {
                dayNumEl.innerHTML = '✗';
                dayNumEl.style.color = '#ef4444';
                dayNumEl.style.fontWeight = '500';
                dayNumEl.style.fontSize = '0.85em';
              }
            }
          } catch(e) { console.warn(e); }
        },

        events: function(fetchInfo, successCallback) {
          const events = [];

          blockedDates.forEach(date => {
            events.push({
              title: 'UNAVAILABLE',
              start: date,
              allDay: true,
              display: 'background',
              backgroundColor: 'rgba(239, 68, 68, .10)',
              classNames: ['fc-blocked']
            });
          });

          let current = new Date(fetchInfo.start);
          const endDate = new Date(fetchInfo.end);
          while (current <= endDate) {
            const year = current.getFullYear();
            const month = String(current.getMonth() + 1).padStart(2,'0');
            const day = String(current.getDate()).padStart(2,'0');
            const monthDay = `${month}-${day}`;

            if (phHolidaysPattern[monthDay]) {
              events.push({
                title: phHolidaysPattern[monthDay].title,
                start: `${year}-${monthDay}`,
                display: 'background',
                backgroundColor: 'rgba(245, 158, 11, .10)',
                classNames: ['fc-holiday']
              });
            }
            current.setDate(current.getDate() + 1);
          }

          successCallback(events);
        },

        dateClick: function(info) {
          const dateStr = info.dateStr;
          if (blockedDates.includes(dateStr)) {
            alert('❌ This date is unavailable. Please choose another date.');
            return false;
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

            const pill = document.getElementById('summaryTimePill');
            if (pill) pill.textContent = timeSelect.value || 'Select time';

            timeSelect.addEventListener('change', () => {
              const pill2 = document.getElementById('summaryTimePill');
              if (pill2) pill2.textContent = timeSelect.value || 'Select time';
            });

            showModal();
          })
          .catch(e => {
            console.error(e);
            alert('Error loading slots.');
          });
      }

      function showModal() {
        const modalEl = document.getElementById('appointmentModal');
        if (appointmentModal) appointmentModal.dispose();
        appointmentModal = new bootstrap.Modal(modalEl, { backdrop: true, keyboard: true });
        appointmentModal.show();
      }

      // ✅ Next: show Payment modal (no proof upload anymore)
      const confirmBtn = document.getElementById('confirmStep1');
      if (confirmBtn) {
        confirmBtn.addEventListener('click', function(e) {
          e.preventDefault();

          const timeSelect = document.getElementById('timeSelect');
          const contactInput = document.querySelector('input[name="contact_number"]');
          const services = document.querySelectorAll('input[name="services[]"]:checked');

          if (!timeSelect.value) { alert('Select time!'); return; }
          if (!contactInput.value) { alert('Enter phone!'); return; }
          if (services.length === 0) { alert('Select service!'); return; }

          document.getElementById('payment_date').value = document.getElementById('selectedDate').value;
          document.getElementById('payment_Time').value = timeSelect.value;
          document.getElementById('payment_contact_number').value = contactInput.value;
          document.getElementById('payment_services').value = JSON.stringify(Array.from(services).map(cb => cb.value));
          document.getElementById('payment_notes').value = document.querySelector('textarea[name="notes"]').value || '';

          document.getElementById('paymentDateText').textContent = document.getElementById('selectedDate').value;
          document.getElementById('paymentTimeText').textContent = timeSelect.value;

          bootstrap.Modal.getInstance(document.getElementById('appointmentModal')).hide();
          new bootstrap.Modal(document.getElementById('paymentModal')).show();
        });
      }

      // ✅ PayMongo Checkout (redirect)
      document.getElementById('payWithGcashBtn').addEventListener('click', async function () {
        try {
          const payload = {
            date: document.getElementById('payment_date').value,
            Time: document.getElementById('payment_Time').value,
            contact_number: document.getElementById('payment_contact_number').value,
            services: document.getElementById('payment_services').value, // JSON string
            notes: document.getElementById('payment_notes').value || '',
          };

          const res = await fetch("{{ route('paymongo.checkout.create') }}", {
  method: "POST",
  headers: {
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-CSRF-TOKEN": "{{ csrf_token() }}"
  },
  body: JSON.stringify(payload)
});


        const raw = await res.text();
console.log("RAW RESPONSE:", raw);

let data;
try {
  data = JSON.parse(raw);
} catch (e) {
  alert("Server returned HTML. Check console RAW RESPONSE.");
  throw e;
}

          if (!res.ok) throw new Error(data.message || "Checkout failed");

          window.location.href = data.checkout_url;
        } catch (err) {
          alert("❌ " + err.message);
          console.error(err);
        }
      });

      // Back
      window.goBackToAppointment = function() {
        const paymentModalEl = document.getElementById('paymentModal');
        const paymentInstance = bootstrap.Modal.getInstance(paymentModalEl);
        if (paymentInstance) paymentInstance.hide();

        const apptModalEl = document.getElementById('appointmentModal');
        new bootstrap.Modal(apptModalEl).show();
      };
    });
  </script>

</x-app-layout>
