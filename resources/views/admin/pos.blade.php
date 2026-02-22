@extends('admin.layouts.app')
@section('content')

<style>
/* ===== CLEAN & MINIMAL POS STYLE ===== */
:root {
  --bg: #f8fafc;
  --panel: #ffffff;
  --border: #e2e8f0;
  --text-main: #1e293b;
  --text-muted: #64748b;
  --primary: #2563eb;
  --success: #2a4d36;
  --danger: #ef4444;
  --radius: 12px;
}

.hidden, .d-none { display: none !important; }

.pos-wrap {
  background-color: var(--bg);
  height: 100vh;
  padding: 12px;
  color: var(--text-main);
  font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial;
  overflow: hidden;
}

/* Header */
.pos-topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 20px;
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  margin-bottom: 20px;
  gap: 12px;
}

.pos-brand h1 { font-size: 1.1rem; font-weight: 800; margin: 0; color: var(--primary); }
.pos-tools { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; justify-content:flex-end; }

.pos-input-search {
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: 8px 16px;
  width: 320px;
  background: #f1f5f9;
  outline: none;
}

.pos-chip {
  display:flex;
  gap:10px;
  align-items:flex-start;
  padding: 8px 12px;
  border-radius: 10px;
  border: 1px solid var(--border);
  background: #fff;
  color: var(--text-main);
  min-width: 260px;
}
.pos-chip .title { font-weight: 700; font-size: 13px; line-height: 1.2; }
.pos-chip .sub { font-size: 11px; color: var(--text-muted); margin-top: 2px; }

/* Layout Grid */
.pos-grid {
  display: grid;
  grid-template-columns: 1fr 400px;
  gap: 20px;
  height: calc(100vh - 92px);
  min-height: 0;
}

.panel {
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  display: flex;
  flex-direction: column;
  min-height: 0;
}

.panel-header {
  padding: 16px;
  border-bottom: 1px solid var(--border);
  font-weight: 800;
  display: flex;
  justify-content: space-between;
}

/* Category Filter */
.cat-row {
  display: flex;
  gap: 8px;
  padding: 12px 16px;
  overflow-x: auto;
  border-bottom: 1px solid var(--border);
}

.cat-btn {
  white-space: nowrap;
  padding: 6px 16px;
  border-radius: 20px;
  border: 1px solid var(--border);
  background: #fff;
  font-size: 13px;
  cursor: pointer;
}

.cat-btn.active {
  background: var(--primary);
  color: #fff;
  border-color: var(--primary);
}

/* Product Cards */
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
  gap: 12px;
  padding: 16px;
  flex: 1;
  min-height: 0;
  overflow-y: auto;
}

.checkout-sidebar{
  position: sticky;
  top: 0;
  align-self: start;
  display: flex;
  flex-direction: column;
  gap: 12px;
  height: calc(100vh - 92px);
  min-height: 0;
}

.checkout-sidebar .panel:last-child{
  flex: 1;
  min-height: 0;
}

.p-card {
  border: 1px solid var(--border);
  padding: 14px;
  border-radius: 10px;
  transition: all 0.15s ease;
  cursor: pointer;
  background: #fff;
}

.p-card:hover { border-color: var(--primary); background: #f8fafc; }
.p-name { font-weight: 800; font-size: 13px; margin-bottom: 6px; display: block; color: var(--text-main); }
.p-price { color: var(--success); font-weight: 900; font-size: 14px; }
.p-old-price { color: #94a3b8; font-size: 12px; text-decoration: line-through; display: block; margin-bottom: 2px; }
.p-discount-tag {
  display: inline-block;
  margin-bottom: 6px;
  font-size: 10px;
  font-weight: 900;
  color: #9f1239;
  background: #ffe4e6;
  border: 1px solid #fecdd3;
  border-radius: 999px;
  padding: 2px 8px;
}

/* Cart/Receipt */
.cart-area {
  height: 400px;
  overflow-y: auto;
  padding: 12px 16px;
  background: #fff;
  border-bottom: 1px solid var(--border);
}
.checkout-sidebar .cart-area{
  height: auto;
  flex: 1;
  min-height: 0;
}
.cart-empty {
  padding: 20px 8px;
  text-align: center;
  color: #64748b;
  font-size: 13px;
}

.cart-item {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 12px;
  padding: 10px 0;
  border-bottom: 1px solid #eef2f7;
}
.cart-item:last-child { border-bottom: none; }

.cart-item .name { font-weight: 800; font-size: 13px; }
.cart-item .meta { font-size: 11px; color: var(--text-muted); margin-top: 2px; }

.qty-btn{
  border: 1px solid var(--border);
  background: #fff;
  border-radius: 6px;
  padding: 2px 10px;
  cursor: pointer;
}
.qty-btn:hover{ border-color: var(--primary); }

/* Totals Section */
.summary-box {
  padding: 16px;
  background: #fff;
  border-top: 1px solid var(--border);
  position: sticky;
  bottom: 0;
  z-index: 2;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 6px;
  font-size: 14px;
}

.total-row {
  display: flex;
  justify-content: space-between;
  margin-top: 10px;
  padding-top: 10px;
  border-top: 2px solid var(--border);
  font-weight: 900;
  font-size: 1.1rem;
  color: var(--text-main);
}

/* Form Controls */
.pos-select, .pos-number {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid var(--border);
  margin-top: 10px;
  outline: none;
  background: #fff;
}

.field-hint {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 8px;
  line-height: 1.3;
}

.btn-primary {
  background: var(--primary);
  color: white;
  border: none;
  padding: 12px;
  border-radius: 10px;
  font-weight: 900;
  width: 100%;
  cursor: pointer;
}
.btn-primary:disabled { background: #cbd5e1; cursor: not-allowed; }

/* responsive */
@media (max-width: 980px){
  .pos-wrap{ height: auto; overflow: visible; }
  .pos-grid{ grid-template-columns: 1fr; height: auto; }
  .checkout-sidebar{
    position: static;
    height: auto;
  }
  .products-grid{ height: 55vh; flex: initial; }
  .pos-input-search{ width: 220px; }
  .pos-chip{ min-width: 220px; }
  .summary-box{ position: static; }
}
</style>

<div class="pos-wrap">
  <div class="pos-topbar">
    <div class="pos-brand">
      <h1>CASHIER <span style="font-weight: 300;">POS</span></h1>
    </div>
    <div class="pos-tools">
      <input type="text" id="global-search" class="pos-input-search" placeholder="Search product name...">

      @if(isset($appointment))
        <div class="pos-chip">
          <div>
            <div class="title">{{ $appointment->client_name ?? 'Appointment Customer' }}</div>
            <div class="sub">
              {{ $appointment->email ?? '' }}
              {{ !empty($appointment->phone_number) ? '• '.$appointment->phone_number : '' }}
            </div>
          </div>
        </div>
      @endif

      <div style="font-size: 13px; color: var(--text-muted)" id="current-time">--:--</div>
    </div>
  </div>

  <form
    action="{{ isset($appointment) ? route('admin.appointments.checkout', $appointment->id) : route('admin.pos.store') }}"
    method="POST"
    id="pos-form"
  >
    @csrf
    <input type="hidden" name="appointment_id" value="{{ $appointment->id ?? '' }}">

    <div class="pos-grid">

      {{-- LEFT --}}
      <div class="panel">
        <div class="cat-row">
          <button type="button" class="cat-btn active" data-category="all">All Items</button>
          <button type="button" class="cat-btn" data-category="frame">Frames</button>
          <button type="button" class="cat-btn" data-category="lens">Lenses</button>
          <button type="button" class="cat-btn" data-category="service">Services</button>
        </div>

        <div class="products-grid" id="products-grid">
          @foreach($products as $product)
            <div class="p-card"
                 data-product-id="{{ $product->id }}"
                 data-category="{{ $product->category }}"
                 data-name="{{ $product->name }}"
                 data-price="{{ $product->price ?? 0 }}"
                 data-original-price="{{ $product->original_price ?? $product->price ?? 0 }}"
                 data-is-discounted="{{ !empty($product->is_discounted) ? '1' : '0' }}"
                 data-discount-label="{{ $product->discount_label ?? '' }}"
                 data-source="{{ $product->source_table ?? 'products' }}">
              <span class="p-name">{{ $product->name }}</span>
              @if(!empty($product->is_discounted))
                <span class="p-discount-tag">
                  DISCOUNTED FRAME{{ !empty($product->discount_label) ? ' (' . $product->discount_label . ')' : '' }}
                </span>
                <span class="p-old-price">PHP {{ number_format($product->original_price ?? 0, 2) }}</span>
              @endif
              <span class="p-price">₱{{ number_format($product->price ?? 0, 2) }}</span>
            </div>
          @endforeach
        </div>
      </div>

      {{-- RIGHT --}}
      <div class="checkout-sidebar">
        <div class="panel">
          <div class="panel-header">Current Order</div>

          <div class="cart-area" id="cart-items">
            <div class="cart-empty">Cart is empty</div>
          </div>

          <div class="summary-box">
            <div class="summary-row">
              <span>Subtotal</span>
              <span id="subtotal">₱0.00</span>
            </div>
            <div class="summary-row">
              <span>Discount</span>
              <span id="discount-display" style="color: var(--danger);">₱0.00</span>
            </div>
            <div class="total-row">
              <span>TOTAL</span>
              <span id="grand-total">₱0.00</span>
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px;">
              <input type="number" id="discount-percent" class="pos-number" placeholder="Disc %" min="0" max="100" step="0.01" value="0">
              <select name="payment_method" id="payment_method" class="pos-select" required>
                <option value="cash">Cash</option>
                <option value="qrph">QRPH (Scan)</option>
              </select>
            </div>
            <div id="free-checkout-note" class="field-hint hidden" style="color:#166534;">
              Free checkout detected (total is zero). This will auto-complete as paid (free).
            </div>

            {{-- CUSTOMER SELECT --}}
            <select name="user_id" class="pos-select" id="user_id">
              <option value="" selected>Choose a customer</option>
              <option value="__walkin__">WALK-IN (No account)</option>
              @foreach($users as $user)
                <option value="{{ $user->id }}"
                        data-email="{{ $user->email ?? '' }}"
                        data-phone="{{ $user->contact_number ?? '' }}">
                  {{ $user->name }}
                </option>
              @endforeach
            </select>

            <div class="field-hint" id="customer-hint">
              Select a member or choose WALK-IN.
            </div>

            {{-- WALK-IN FIELDS --}}
            <div id="walkin-fields" class="hidden">
              <input type="text" name="customer_name" class="pos-number" placeholder="Walk-in name" id="walkin-name">
              <input type="text" name="customer_phone" class="pos-number" placeholder="Walk-in phone (optional)" id="walkin-phone">
              <input type="email" name="customer_email" class="pos-number" placeholder="Walk-in email (optional)" id="walkin-email">
            </div>

            {{-- MEMBER PREVIEW --}}
            <div id="member-preview" class="hidden" style="margin-top:10px; padding:10px; border:1px solid var(--border); border-radius:10px; background:#fff;">
              <div style="font-weight:900; font-size:13px;" id="member-name">—</div>
              <div style="font-size:12px; color:var(--text-muted); margin-top:2px;" id="member-meta">—</div>
            </div>

            <button type="submit" id="checkout-btn" class="btn-primary" style="margin-top: 15px;" disabled>
              COMPLETE TRANSACTION
            </button>
          </div>
        </div>
      </div>

    </div>

    <input type="hidden" name="total_amount" id="total_amount">
    <input type="hidden" name="final_amount" id="final_amount">
    <input type="hidden" name="discount" id="discount_amount" value="0">
  </form>
</div>

<!-- QRPH MODAL -->
<div id="qrph-modal" style="
  position: fixed; inset: 0; background: rgba(0,0,0,.45);
  display:none; align-items:center; justify-content:center; z-index:9999;
">
  <div style="
    width: 420px; max-width: calc(100vw - 30px);
    background: #fff; border-radius: 14px; border: 1px solid #e2e8f0;
    padding: 16px;
  ">
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <div style="font-weight:900;">Scan to Pay (QRPH)</div>
      <button type="button" id="qrph-close" class="qty-btn">X</button>
    </div>

    <div style="margin-top:10px; font-size:13px; color:#64748b;">
      <div>Reference: <b id="qrph-ref">-</b></div>
      <div>Amount: <b id="qrph-amount">-</b></div>
      <div>Expires: <b id="qrph-exp">-</b></div>
      <div>Status: <b id="qrph-status">pending</b></div>
    </div>

    <div style="margin-top:12px; border:1px solid #e2e8f0; border-radius:12px; padding:12px; text-align:center;">
      <img id="qrph-img" src="" alt="QRPH" style="max-width:100%; height:auto;" />
    </div>

    <div style="display:grid; gap:10px; margin-top:12px;">
      <button type="button" id="qrph-refresh" class="btn-primary" style="background:#0f172a;">
        CHECK STATUS
      </button>
      <button type="button" id="qrph-cancel" class="btn-primary" style="background:#ef4444;">
        CANCEL / CLOSE
      </button>
    </div>
  </div>
</div>
<!-- RECEIPT MODAL -->
<div id="receipt-modal" style="
  position: fixed; inset: 0; background: rgba(0,0,0,.45);
  display:none; align-items:center; justify-content:center; z-index:10000;
">
  <div style="
    width: 520px; max-width: calc(100vw - 30px);
    background: #fff; border-radius: 14px; border: 1px solid #e2e8f0;
    padding: 16px;
  ">
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <div style="font-weight:900;">Receipt</div>
      <button type="button" id="receipt-close" class="qty-btn">X</button>
    </div>

    <div id="receipt-body" style="
      margin-top:12px;
      border:1px solid #e2e8f0;
      border-radius:12px;
      padding:12px;
      background:#fcfcfd;
      max-height: 65vh;
      overflow:auto;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 12px;
      white-space: pre-wrap;
    ">Loading receipt…</div>

    <div style="display:grid; gap:10px; margin-top:12px;">
      <a id="receipt-download" href="#" class="btn-primary" style="text-align:center; text-decoration:none;" target="_blank">
        DOWNLOAD TXT
      </a>
      <button type="button" id="receipt-done" class="btn-primary" style="background:#0f172a;">
        DONE (NEW SALE)
      </button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const initialReceiptTxId = @json(session('receipt_tx_id'));

  // ======================
  // STATE
  // ======================
  let cart = [];
  let qrPollTimer = null;
  let currentTxId = null;

  // ======================
  // CLOCK
  // ======================
  function updateTime() {
    const now = new Date();
    const t = now.toLocaleString('en-PH', { timeZone: 'Asia/Manila' });
    const el = document.getElementById('current-time');
    if (el) el.textContent = t;
  }
  updateTime();
  setInterval(updateTime, 1000);

  // ======================
  // CUSTOMER UI
  // ======================
  const userSelect = document.getElementById('user_id');
  const walkinFields = document.getElementById('walkin-fields');
  const memberPreview = document.getElementById('member-preview');
  const memberName = document.getElementById('member-name');
  const memberMeta = document.getElementById('member-meta');
  const hint = document.getElementById('customer-hint');

  function setHidden(el, hidden) {
    if (!el) return;
    el.classList.toggle('hidden', !!hidden);
  }

  function clearWalkinInputs() {
    const n = document.getElementById('walkin-name');
    const p = document.getElementById('walkin-phone');
    const e = document.getElementById('walkin-email');
    if (n) n.value = '';
    if (p) p.value = '';
    if (e) e.value = '';
  }

  function updateCustomerUI() {
    const val = userSelect?.value || '';

    if (val === '') {
      setHidden(walkinFields, true);
      setHidden(memberPreview, true);
      if (hint) hint.textContent = 'Choose a customer to continue.';
      clearWalkinInputs();
      return;
    }

    if (val === '__walkin__') {
      setHidden(walkinFields, false);
      setHidden(memberPreview, true);
      if (hint) hint.textContent = 'Walk-in selected.';
      return;
    }

    setHidden(walkinFields, true);
    setHidden(memberPreview, false);
    clearWalkinInputs();

    const opt = userSelect.options[userSelect.selectedIndex];
    if (memberName) memberName.textContent = opt?.textContent?.trim() || '—';
    if (memberMeta) memberMeta.textContent =
      [opt?.dataset?.email, opt?.dataset?.phone].filter(Boolean).join(' • ') || 'No contact info';
  }

  userSelect?.addEventListener('change', updateCustomerUI);
  updateCustomerUI();

  // ======================
  // FILTERS
  // ======================
  let activeCategory = 'all';
  let activeQuery = '';

  function applyFilters() {
    document.querySelectorAll('.p-card').forEach(card => {
      const categoryOk = (activeCategory === 'all' || card.dataset.category === activeCategory);
      const name = (card.dataset.name || '').toLowerCase();
      const queryOk = (!activeQuery || name.includes(activeQuery));
      card.classList.toggle('hidden', !(categoryOk && queryOk));
    });
  }

  document.querySelectorAll('.cat-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      activeCategory = btn.dataset.category || 'all';
      applyFilters();
    });
  });

  document.getElementById('global-search')?.addEventListener('input', (e) => {
    activeQuery = (e.target.value || '').trim().toLowerCase();
    applyFilters();
  });

  // ======================
  // CART RENDER + TOTALS
  // ======================
  function renderCart() {
    const cartContainer = document.getElementById('cart-items');
    if (!cartContainer) return;

    if (!cart.length) {
      cartContainer.innerHTML = '<div class="cart-empty">Cart is empty</div>';
    } else {
      cartContainer.innerHTML = cart.map((item, index) => `
        <div class="cart-item">
          <div>
            <div class="name">${item.name}</div>
            ${item.isDiscounted ? `<div class="meta" style="color:#b91c1c;font-weight:700;">Discounted Frame${item.discountLabel ? ` (${item.discountLabel})` : ''}</div>` : ''}
            <div class="meta">₱${item.price.toFixed(2)} x ${item.quantity}</div>
          </div>
          <div style="text-align:right;">
            <div style="font-weight:900;">₱${(item.price * item.quantity).toFixed(2)}</div>
            <div style="margin-top:6px;">
              <button type="button" class="qty-btn" onclick="updateQuantity(${index}, -1)">-</button>
              <span style="margin:0 8px;">${item.quantity}</span>
              <button type="button" class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
            </div>
          </div>
        </div>
      `).join('');
    }

    updateTotals();
  }

  function updateTotals() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const discountPercent = parseFloat(document.getElementById('discount-percent')?.value || '0') || 0;
    const discountAmount = subtotal * (discountPercent / 100);
    const grandTotal = Math.max(0, subtotal - discountAmount);
    const isFreeCheckout = grandTotal <= 0.00001;

    const subtotalEl = document.getElementById('subtotal');
    const discEl = document.getElementById('discount-display');
    const totalEl = document.getElementById('grand-total');

    if (subtotalEl) subtotalEl.textContent = `₱${subtotal.toFixed(2)}`;
    if (discEl) discEl.textContent = `₱${discountAmount.toFixed(2)}`;
    if (totalEl) totalEl.textContent = `₱${grandTotal.toFixed(2)}`;

    const totalAmount = document.getElementById('total_amount');
    const finalAmount = document.getElementById('final_amount');
    const discountAmountEl = document.getElementById('discount_amount');
    const paymentSelect = document.getElementById('payment_method');
    const freeNote = document.getElementById('free-checkout-note');

    if (totalAmount) totalAmount.value = subtotal.toFixed(2);
    if (finalAmount) finalAmount.value = grandTotal.toFixed(2);
    if (discountAmountEl) discountAmountEl.value = discountAmount.toFixed(2);

    if (paymentSelect) {
      if (isFreeCheckout && cart.length > 0) {
        paymentSelect.value = 'cash';
        paymentSelect.disabled = true;
      } else {
        paymentSelect.disabled = false;
      }
    }
    if (freeNote) {
      freeNote.classList.toggle('hidden', !(isFreeCheckout && cart.length > 0));
    }

    const btn = document.getElementById('checkout-btn');
    if (btn) {
      btn.disabled = (cart.length === 0);
      btn.innerText = (isFreeCheckout && cart.length > 0)
        ? 'COMPLETE FREE TRANSACTION'
        : 'COMPLETE TRANSACTION';
    }
  }

  document.getElementById('discount-percent')?.addEventListener('input', updateTotals);

  // expose qty function for inline onclick
  window.updateQuantity = function(index, change) {
    if (!cart[index]) return;
    cart[index].quantity += change;
    if (cart[index].quantity <= 0) cart.splice(index, 1);
    renderCart();
  };

  // ======================
  // ADD ITEM CLICK (FIXED)
  // ======================
  document.querySelectorAll('.p-card').forEach(card => {
    card.addEventListener('click', function() {
      const id = this.dataset.productId;
      const name = this.dataset.name;
      const price = parseFloat(this.dataset.price || '0');
      const originalPrice = parseFloat(this.dataset.originalPrice || this.dataset.price || '0');
      const isDiscounted = this.dataset.isDiscounted === '1';
      const discountLabel = this.dataset.discountLabel || '';
      const source = this.dataset.source || 'products';

      const existing = cart.find(x => x.id == id && x.source === source);
      if (existing) existing.quantity += 1;
      else cart.push({ id, name, price, originalPrice, isDiscounted, discountLabel, quantity: 1, source });

      renderCart();
    });
  });

  // ======================
  // MODALS
  // ======================
  function closeQrModal() {
    const m = document.getElementById('qrph-modal');
    if (m) m.style.display = 'none';
    if (qrPollTimer) clearInterval(qrPollTimer);
    qrPollTimer = null;
  }

  document.getElementById('qrph-close')?.addEventListener('click', closeQrModal);
  document.getElementById('qrph-cancel')?.addEventListener('click', closeQrModal);

  document.getElementById('receipt-close')?.addEventListener('click', () => {
    document.getElementById('receipt-modal').style.display = 'none';
  });

  document.getElementById('receipt-done')?.addEventListener('click', () => {
    document.getElementById('receipt-modal').style.display = 'none';
  });

  async function openReceiptModal(txId) {
    const modal = document.getElementById('receipt-modal');
    const body = document.getElementById('receipt-body');
    const dl = document.getElementById('receipt-download');

    if (!modal || !body || !dl) return;

    modal.style.display = 'flex';
    body.textContent = 'Loading receipt…';

    try {
      const res = await fetch(`/admin/pos/tx/${txId}/receipt`, {
        headers: { 'Accept': 'application/json', 'ngrok-skip-browser-warning': 'true' }
      });
      const data = await res.json();

      if (!data.success) {
        body.textContent = data.message || 'Failed to load receipt.';
        return;
      }

      body.textContent = data.text || '(empty receipt)';
      dl.href = data.download_url || '#';
    } catch (e) {
      console.error(e);
      body.textContent = 'Error loading receipt.';
    }
  }

  // ======================
  // QR STATUS POLL
  // ======================
  async function pollTxStatusOnce() {
    if (!currentTxId) return;

    try {
      const res = await fetch(`/admin/pos/tx/${currentTxId}/status`, {
        headers: { 'Accept': 'application/json', 'ngrok-skip-browser-warning': 'true' }
      });

      const data = await res.json();
      const st = data.payment_status || 'pending_payment';
      const stEl = document.getElementById('qrph-status');
      if (stEl) stEl.textContent = st;

      if (st === 'paid') {
        if (stEl) stEl.textContent = 'PAID ✅';
        if (qrPollTimer) clearInterval(qrPollTimer);

        setTimeout(async () => {
          closeQrModal();

          // clear cart
          cart = [];
          renderCart();

          // show receipt
          await openReceiptModal(currentTxId);

          currentTxId = null;
        }, 400);
      }
    } catch (e) {
      console.error("Poll error", e);
    }
  }

  document.getElementById('qrph-refresh')?.addEventListener('click', pollTxStatusOnce);

  // ======================
  // SUBMIT
  // ======================
  document.getElementById('pos-form')?.addEventListener('submit', async function(e) {
    let method = document.getElementById('payment_method')?.value;
    const finalAmountValue = parseFloat(document.getElementById('final_amount')?.value || '0') || 0;
    const isFreeCheckout = finalAmountValue <= 0.00001;
    if (isFreeCheckout) {
      method = 'free';
    }
    const btn = document.getElementById('checkout-btn');

    if (!cart.length) {
      e.preventDefault();
      alert('Please add items to cart first!');
      return false;
    }

    // CASH FLOW
    if (method !== 'qrph') {
      e.preventDefault();
      if (btn) { btn.disabled = true; btn.innerText = "PROCESSING..."; }

      const formData = new FormData(this);
      cart.forEach((item, index) => {
        formData.append(`items[${index}][product_id]`, item.id);
        formData.append(`items[${index}][source]`, item.source);
        formData.append(`items[${index}][quantity]`, item.quantity);
      });

      try {
        const res = await fetch(this.action, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': `{{ csrf_token() }}`,
            'ngrok-skip-browser-warning': 'true'
          },
          body: formData
        });

        const data = await res.json();
        if (!res.ok || !data.success) {
          alert("Error: " + (data.message || 'Checkout failed.'));
          return false;
        }

        const txId = data.pos_transaction_id;
        if (!txId) {
          alert('Transaction saved but no receipt transaction id was returned.');
          return false;
        }

        cart = [];
        renderCart();
        await openReceiptModal(txId);
      } catch (err) {
        console.error(err);
        alert("System Error: Could not complete cash checkout.");
      } finally {
        if (btn) { btn.disabled = false; btn.innerText = "COMPLETE TRANSACTION"; }
      }
      return false;
    }

    // QRPH FLOW
    e.preventDefault();
    if (btn) { btn.disabled = true; btn.innerText = "GENERATING QR..."; }

    const payload = {
      appointment_id: document.querySelector('input[name="appointment_id"]')?.value || null,
      user_id: userSelect.value === '__walkin__' ? null : userSelect.value,
      customer_name: document.getElementById('walkin-name')?.value,
      customer_phone: document.getElementById('walkin-phone')?.value,
      customer_email: document.getElementById('walkin-email')?.value,
      discount_percent: document.getElementById('discount-percent')?.value,
      items: cart.map(i => ({ product_id: i.id, quantity: i.quantity, source: i.source }))
    };

    try {
      const res = await fetch(`{{ route('admin.pos.qrph') }}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': `{{ csrf_token() }}`,
          'ngrok-skip-browser-warning': 'true'
        },
        body: JSON.stringify(payload)
      });

      const data = await res.json();
      console.log('QRPH response:', data);

      if (data.success) {
        currentTxId = data.pos_transaction_id;

        document.getElementById('qrph-ref').textContent = data.reference_code || 'N/A';
        document.getElementById('qrph-amount').textContent = `₱${data.amount}`;
        document.getElementById('qrph-exp').textContent = data.expires_at || 'N/A';
        document.getElementById('qrph-status').textContent = 'pending_payment';

        const qrImg = document.getElementById('qrph-img');
        let qr = data.qr_image;

        if (qr && !qr.startsWith('http') && !qr.startsWith('data:image')) {
          qr = 'data:image/png;base64,' + qr;
        }

        if (qrImg) {
          qrImg.src = qr || '';
          qrImg.style.display = qr ? 'block' : 'none';
        }

        document.getElementById('qrph-modal').style.display = 'flex';
        qrPollTimer = setInterval(pollTxStatusOnce, 3000);

      } else {
        alert("Error: " + (data.message || 'Unknown error'));
      }

    } catch (err) {
      console.error(err);
      alert("System Error: Could not generate QR. Check browser console.");
    } finally {
      if (btn) { btn.disabled = false; btn.innerText = "COMPLETE TRANSACTION"; }
    }
  });

  // initial render
  renderCart();

  // Fallback: if server redirected after successful cash checkout, open receipt modal automatically.
  if (initialReceiptTxId) {
    openReceiptModal(initialReceiptTxId);
  }

});
</script>

@endsection
