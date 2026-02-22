<x-app-layout>
  <div class="ui-page">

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
    <div class="ui-calendar-legend" aria-label="Calendar legend">
      <span class="ui-legend-item"><span class="ui-legend-dot ui-legend-dot--available"></span>Available day</span>
      <span class="ui-legend-item"><span class="ui-legend-dot ui-legend-dot--blocked"></span>Unavailable day</span>
      <span class="ui-legend-item"><span class="ui-legend-dot ui-legend-dot--holiday"></span>Holiday</span>
    </div>
  </div>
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

          <!-- Payment method (QRPH) -->
          <div class="ui-section">
            <div class="ui-section__title">Payment Method</div>

            <div class="ui-methodrow">
              <div class="ui-methodrow__left">
                <div class="ui-gcash-badge">QRPH</div>
                <div class="ui-methodrow__text">QRPH (PayMongo)</div>
              </div>
              <div class="ui-methodrow__chev">›</div>
            </div>

            <div class="ui-help" style="margin-top:10px;">
              You will be redirected to PayMongo Checkout (QRPH). If using one phone only, take a screenshot of the QR, then in GCash use Scan QR > Album/Upload QR to pay.
            </div>
            <div class="ui-help" style="margin-top:6px;">
              Alternative: open this booking page on another device and scan the QR using your phone.
            </div>

            <div class="ui-help" style="margin-top:12px; border:1px solid #fde68a; background:#fffbeb; color:#92400e; border-radius:12px; padding:10px;">
              Cancellation/Refund Policy:
              1) One reschedule request per appointment and once every 7 days.
              2) Cancelling within 24 hours is non-refundable.
              3) Repeated refund requests may be restricted.
              4) For QRPH payments, refunds are processed in-clinic only after admin approval.
              5) If approved, a unique refund claim code is issued and must be presented at the clinic cashier.
            </div>

            <label style="display:flex; gap:8px; margin-top:12px; font-size:13px; color:#334155; align-items:flex-start;">
              <input type="checkbox" id="policyAgreeCheckbox" style="margin-top:2px;">
              <span>I understand and agree to the cancellation, reschedule, and refund policy.</span>
            </label>
          </div>
        </div>

        <div class="modal-footer ui-modal__footer">
          <button type="button" class="btn btn-light ui-btn ui-btn--ghost" onclick="goBackToAppointment()">Back</button>

          <!-- ✅ PAYMONGO BUTTON -->
          <button type="button" class="btn btn-success ui-btn ui-btn--success" id="payWithGcashBtn" disabled>
            Pay ₱50 via QRPH
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- ✅ THEME -->
  <style>
    :root{
      --bg:#ffffff;
      --text:#0f172a;
      --muted:#64748b;
      --border: rgba(148, 163, 184, .26);
      --surface:#f8fbff;
      --ring: rgba(37, 99, 235, .24);

      --blue:#2563eb;
      --blue2:#1d4ed8;

      --green:#16a34a;
      --green2:#15803d;

      --radius: 22px;
      --radius2: 18px;

      --shadow: 0 18px 40px rgba(2, 6, 23, .08);
      --shadowSm: 0 10px 24px rgba(2, 6, 23, .06);
    }

    body, .modal-content, .fc, .btn, .form-control, .form-select, label {
      font-family: 'Nunito Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
      color: var(--text);
      font-weight: 400;
      letter-spacing: 0;
    }

    .ui-card{
      background: linear-gradient(180deg, #ffffff 0%, #fcfdff 100%);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 14px;
      position: relative;
      overflow: hidden;
      animation: ui-fade .28s ease;
    }
    .ui-card::before{
      content: "";
      position: absolute;
      width: 240px;
      height: 240px;
      right: -130px;
      top: -160px;
      background: radial-gradient(circle, rgba(37,99,235,.14), rgba(37,99,235,0));
      pointer-events: none;
    }
    .ui-page{
      max-width: 100%;
      margin: 2px auto 0;
    }
    .ui-card__head{
      padding: 4px 6px 12px;
      position: relative;
      z-index: 1;
    }
    .ui-eyebrow{
      font-size: .74rem;
      color: var(--muted);
      text-transform: uppercase;
      font-weight: 700;
      letter-spacing: .16em;
    }
    .ui-title{
      margin: 6px 0 0;
      font-size: 1.75rem;
      font-weight: 800;
      letter-spacing: -.03em;
    }
    .ui-subtitle{
      margin: 4px 0 0;
      font-size: .95rem;
      color: var(--muted);
      font-weight: 400;
    }

    .card-box--main{
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
    }

    .ui-calendar{
      background: linear-gradient(180deg, #ffffff 0%, var(--surface) 100%);
      border: 1px solid rgba(148, 163, 184, .20);
      border-radius: var(--radius2);
      padding: 12px;
      box-shadow: inset 0 1px 0 rgba(255,255,255,.95);
      min-height: 0;
      position: relative;
      z-index: 1;
    }

    .fc-theme-standard td, .fc-theme-standard th{ border-color: rgba(148,163,184,.20) !important; }
    .fc .fc-scrollgrid{ border: none !important; }
    .fc .fc-toolbar.fc-header-toolbar{
      margin-bottom: .9rem;
      padding: 2px 2px 8px;
    }
    .fc .fc-toolbar-chunk{
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .fc .fc-toolbar-title{
      font-size: 1.2rem !important;
      font-weight: 800 !important;
      letter-spacing: -.02em;
    }
    .ui-calendar-legend{
      display:flex;
      flex-wrap:wrap;
      gap:10px 16px;
      margin-top:10px;
      padding: 0 2px 2px;
    }
    .ui-legend-item{
      display:inline-flex;
      align-items:center;
      gap:8px;
      font-size:.78rem;
      color: var(--muted);
      font-weight: 600;
    }
    .ui-legend-dot{
      width:10px;
      height:10px;
      border-radius:999px;
      display:inline-block;
      border:1px solid rgba(148,163,184,.35);
    }
    .ui-legend-dot--available{
      background: rgba(37,99,235,.14);
      border-color: rgba(37,99,235,.28);
    }
    .ui-legend-dot--blocked{
      background: rgba(239,68,68,.20);
      border-color: rgba(239,68,68,.28);
    }
    .ui-legend-dot--holiday{
      background: rgba(245,158,11,.25);
      border-color: rgba(245,158,11,.35);
    }
    .fc .fc-button{
      background: rgba(255,255,255,.9) !important;
      border: 1px solid rgba(148,163,184,.34) !important;
      border-radius: 999px !important;
      padding: 7px 13px !important;
      color: var(--text) !important;
      font-weight: 700 !important;
      box-shadow: 0 4px 10px rgba(15,23,42,.05) !important;
      font-size: .82rem !important;
      text-transform: lowercase !important;
    }
    .fc .fc-button:hover{
      background: #fff !important;
      border-color: rgba(37,99,235,.28) !important;
      transform: translateY(-1px);
    }
    .fc .fc-button-primary:not(:disabled).fc-button-active{
      background: linear-gradient(135deg, var(--blue), var(--blue2)) !important;
      border-color: rgba(37,99,235,.35) !important;
      color: #fff !important;
      box-shadow: 0 10px 18px rgba(37,99,235,.28) !important;
    }
    .fc .fc-col-header-cell-cushion{
      font-size: .77rem;
      font-weight: 700;
      color: var(--muted);
      letter-spacing: .03em;
      text-decoration:none !important;
    }
    .fc .fc-daygrid-day-frame{
      padding: 6px;
      min-height: 54px;
    }
    .fc .fc-daygrid-day{
      border-radius: 14px;
      transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
    }
    .fc .fc-daygrid-day:hover{
      background: rgba(37, 99, 235, .08);
      box-shadow: inset 0 0 0 1px rgba(37,99,235,.14);
      transform: translateY(-1px) scale(1.01);
      cursor: pointer;
    }
    .fc .fc-daygrid-day-number{
      width: 30px;
      height: 30px;
      border-radius: 999px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: .82rem;
      font-weight: 700;
      color: var(--text);
      transition: background .2s ease;
    }
    .fc .fc-day-sat .fc-daygrid-day-number,
    .fc .fc-day-sun .fc-daygrid-day-number{ color:#334155; }

    @media (max-width: 992px){
      .ui-page{
        max-width: 100%;
      }
      .ui-card{
        padding: 12px;
      }
      .fc .fc-toolbar.fc-header-toolbar{
        margin-bottom: .55rem;
      }
      .fc .fc-toolbar-title{
        font-size: 1.05rem !important;
      }
    }
    .fc .fc-day-today{
      outline: 2px solid var(--ring);
      outline-offset: -2px;
      background: linear-gradient(180deg, rgba(37,99,235,.07), rgba(37,99,235,.02)) !important;
    }
    .fc .fc-day-today .fc-daygrid-day-number{
      background: rgba(37,99,235,.14);
      color: #1e3a8a;
    }
    .fc-day-past{ opacity: .45; }
    .fc-blocked{
      background: rgba(239, 68, 68, .10) !important;
      color: #ef4444 !important;
      cursor: not-allowed !important;
    }
    .fc-blocked .fc-daygrid-day-number{ color:#ef4444 !important; }
    .fc-holiday{ background: rgba(245, 158, 11, .12) !important; }

    @keyframes ui-fade{
      from{ opacity: .0; transform: translateY(8px); }
      to{ opacity: 1; transform: translateY(0); }
    }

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
        height: 440,
        fixedWeekCount: false,
        showNonCurrentDates: true,
        headerToolbar: {
          left: 'prev,next',
          center: 'title',
          right: ''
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
            const bookedSet = new Set(data.bookedTimesDisplay || []);
            const cutoffSet = new Set(data.sameDayBlockedTimes || []);
            times.forEach(time => {
              const opt = document.createElement('option');
              opt.value = time;
              if (bookedSet.has(time)) {
                opt.textContent = `${time} (Booked)`;
                opt.disabled = true;
              } else if (cutoffSet.has(time)) {
                opt.textContent = `${time} (Unavailable - 2-hour cutoff)`;
                opt.disabled = true;
              } else {
                opt.textContent = time;
                opt.disabled = false;
              }
              timeSelect.appendChild(opt);
            });

            if ((data.sameDayBlockedTimes || []).length > 0 && data.cutoffLabel) {
              const note = document.createElement('option');
              note.value = '';
              note.textContent = `Same-day rule: choose ${data.cutoffLabel} or later`;
              note.disabled = true;
              timeSelect.insertBefore(note, timeSelect.children[1] || null);
            }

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
          const policyAgreeCheckbox = document.getElementById('policyAgreeCheckbox');
          const payWithGcashBtn = document.getElementById('payWithGcashBtn');
          if (policyAgreeCheckbox) policyAgreeCheckbox.checked = false;
          if (payWithGcashBtn) payWithGcashBtn.disabled = true;

          bootstrap.Modal.getInstance(document.getElementById('appointmentModal')).hide();
          new bootstrap.Modal(document.getElementById('paymentModal')).show();
        });
      }

      // ✅ PayMongo Checkout (redirect)
      document.getElementById('payWithGcashBtn').addEventListener('click', async function () {
        try {
          const policyAgreed = document.getElementById('policyAgreeCheckbox')?.checked;
          if (!policyAgreed) {
            alert("Please agree to the cancellation and refund policy before payment.");
            return;
          }

          const payload = {
            date: document.getElementById('payment_date').value,
            Time: document.getElementById('payment_Time').value,
            contact_number: document.getElementById('payment_contact_number').value,
            services: document.getElementById('payment_services').value, // JSON string
            notes: document.getElementById('payment_notes').value || '',
            policy_agreed: true,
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

      const policyAgreeCheckbox = document.getElementById('policyAgreeCheckbox');
      const payWithGcashBtn = document.getElementById('payWithGcashBtn');
      policyAgreeCheckbox?.addEventListener('change', function() {
        if (payWithGcashBtn) {
          payWithGcashBtn.disabled = !this.checked;
        }
      });
    });
  </script>

</x-app-layout>

