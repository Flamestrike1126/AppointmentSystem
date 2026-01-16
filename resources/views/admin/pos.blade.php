@extends('layouts.app')
@section('content')

<style>
    .pos-container {
        max-width: 1400px;
        margin: 0 auto;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .pos-header {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        margin: 20px;
        padding: 25px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .receipt-area {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        margin: 20px;
        overflow: hidden;
    }
    .receipt-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 30px;
        text-align: center;
    }
    .items-section {
        height: 500px;
        overflow-y: auto;
        background: #f8f9ff;
    }
    .totals-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
    }
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin: 20px 0;
    }
    .category-btn {
        height: 80px;
        border-radius: 15px;
        font-size: 16px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .category-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 15px;
        padding: 20px;
    }
    .product-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        opacity: 0.6;
    }
    .product-card.active, .product-card:hover {
        opacity: 1;
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    .product-price {
        font-size: 20px;
        font-weight: bold;
        color: #333;
        margin: 10px 0;
    }
    .cart-item {
        background: white;
        border-radius: 10px;
        margin: 10px 0;
        padding: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    .qty-controls {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .qty-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        font-size: 18px;
        font-weight: bold;
        transition: all 0.2s;
    }
    .qty-btn:hover {
        transform: scale(1.1);
    }
    .payment-section {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 25px;
        margin: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .btn-checkout {
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        border: none;
        height: 60px;
        font-size: 20px;
        font-weight: bold;
        border-radius: 30px;
        transition: all 0.3s ease;
    }
    .btn-checkout:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 30px rgba(255,107,107,0.4);
    }
    .search-box {
        border-radius: 25px;
        border: 2px solid #e0e6ed;
        padding: 15px 25px;
        font-size: 16px;
    }
    @media (max-width: 768px) {
        .pos-container { margin: 10px; }
        .product-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
    }
</style>

<div class="pos-container">
    {{-- Header --}}
    <div class="pos-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="mb-0 fw-bold text-primary">
                    <i class="fas fa-cash-register me-3"></i>
                    CASHIER POS
                </h1>
                <p class="mb-0 text-muted">Quick & Easy Transactions</p>
            </div>
            <div class="col-md-3">
                <input type="text" id="global-search" class="form-control search-box" placeholder="🔍 Search products...">
            </div>
            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text">🕒</span>
                    <input type="text" id="current-time" class="form-control" readonly>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.pos.store') }}" method="POST" id="pos-form">
        @csrf

        {{-- Main Content - Split Layout --}}
        <div class="row g-0">
            {{-- Left: Categories & Products (60%) --}}
            <div class="col-lg-8">
                <div class="receipt-area">
                    <div class="receipt-header">
                        <h3>🛍️ PRODUCTS CATALOG</h3>
                        <small>Select products to add to cart</small>
                    </div>
                    
                    {{-- Category Buttons --}}
                    <div class="category-grid px-4 py-3">
                        <button type="button" class="btn btn-primary category-btn active" data-category="all">
                            <i class="fas fa-th-large mb-2 d-block"></i> ALL
                        </button>
                        <button type="button" class="btn btn-info category-btn" data-category="frame">
                            <i class="fas fa-glasses mb-2 d-block"></i> FRAMES
                        </button>
                        <button type="button" class="btn btn-success category-btn" data-category="lens">
                            <i class="fas fa-eye mb-2 d-block"></i> LENSES
                        </button>
                        <button type="button" class="btn btn-warning category-btn" data-category="service">
                            <i class="fas fa-tools mb-2 d-block"></i> SERVICES
                        </button>
                    </div>

                    {{-- Products Grid --}}
                    <div class="product-grid" id="products-grid">
                        @foreach($products as $product)
                        <div class="product-card" 
                             data-product-id="{{ $product->id }}"
                             data-category="{{ $product->category }}"
                             data-name="{{ $product->name }}"
                             data-price="{{ $product->price ?? 0 }}">
                            <div class="fw-bold">{{ $product->name }}</div>
                            <div class="product-price text-success">₱{{ number_format($product->price ?? 0, 2) }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right: Receipt & Payment (40%) --}}
            <div class="col-lg-4">
                <div class="receipt-area h-100">
                    <div class="receipt-header">
                        <h4>📋 RECEIPT</h4>
                        <div id="receipt-number" class="h6">Receipt #<span>0001</span></div>
                    </div>

                    {{-- Cart Items --}}
                    <div class="items-section p-3" id="cart-items">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-shopping-cart fa-3x mb-3 opacity-50"></i>
                            <p class="mb-0">No items in cart</p>
                        </div>
                    </div>

                    {{-- Totals --}}
                    <div class="totals-section">
                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <div class="h5 mb-1">Subtotal</div>
                                <div class="h4 mb-0" id="subtotal">₱0.00</div>
                            </div>
                            <div class="col-6">
                                <div class="h5 mb-1">Discount</div>
                                <div class="h4 mb-0" id="discount-display">₱0.00</div>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="h3 fw-bold">TOTAL</div>
                                <div class="h2 mb-0 fw-bold" id="grand-total">₱0.00</div>
                            </div>
                            <div class="col-6">
                                <input type="hidden" name="total_amount" id="total_amount">
                                <input type="hidden" name="final_amount" id="final_amount">
                            </div>
                        </div>

                        {{-- Payment Method & Discount --}}
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <select name="payment_method" class="form-select form-select-lg" required>
                                    <option value="cash">💵 Cash</option>
                                    <option value="card">💳 Card</option>
                                    <option value="gcash">💳 GCash</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <div class="input-group">
                                    <input type="number" class="form-control form-control-lg" id="discount-percent" 
                                           placeholder="0%" min="0" max="100" step="0.01" value="0">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-light btn-lg" id="clear-cart">
                                <i class="fas fa-trash me-2"></i>Clear Cart
                            </button>
                            <button type="submit" class="btn btn-warning btn-lg text-white" id="checkout-btn" disabled>
                                <i class="fas fa-check-circle me-2"></i>Complete Sale
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Quick Customer Select --}}
                <div class="payment-section">
                    <h6>👤 Customer</h6>
                    <select name="user_id" class="form-select mb-2" required>
                        <option value="">Walk-in Customer</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let cart = [];
    let receiptCounter = 1;
    
    // Update time
    function updateTime() {
        const now = new Date();
        document.getElementById('current-time').value = now.toLocaleString('en-PH', {
            timeZone: 'Asia/Manila'
        });
    }
    updateTime();
    setInterval(updateTime, 1000);
    
    // Receipt number
    document.getElementById('receipt-number').querySelector('span').textContent = 
        String(receiptCounter).padStart(4, '0');

    // Category filtering
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            const category = btn.dataset.category;
            document.querySelectorAll('.product-card').forEach(card => {
                card.classList.toggle('d-none', category !== 'all' && card.dataset.category !== category);
                if (!card.classList.contains('d-none')) card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });
    });

    // Global search
    document.getElementById('global-search').addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(card => {
            const matches = card.dataset.name.toLowerCase().includes(query);
            card.classList.toggle('d-none', !matches);
        });
    });

    // Add to cart
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', function() {
            if (this.classList.contains('d-none')) return;
            
            const productId = this.dataset.productId;
            const name = this.dataset.name;
            const price = parseFloat(this.dataset.price);
            
            const existing = cart.find(item => item.id == productId);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({ id: productId, name, price, quantity: 1 });
            }
            
            renderCart();
            this.classList.add('active');
            setTimeout(() => this.classList.remove('active'), 200);
        });
    });

    // Render cart
    function renderCart() {
        const cartContainer = document.getElementById('cart-items');
        if (cart.length === 0) {
            cartContainer.innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="fas fa-shopping-cart fa-3x mb-3 opacity-50"></i>
                    <p class="mb-0">No items in cart</p>
                </div>
            `;
            document.getElementById('checkout-btn').disabled = true;
            return;
        }

        let html = '';
        cart.forEach((item, index) => {
            const subtotal = item.price * item.quantity;
            html += `
                <div class="cart-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <strong>${item.name}</strong>
                            <div>₱${item.price.toFixed(2)} × ${item.quantity}</div>
                        </div>
                        <div class="ms-3">
                            <div class="fw-bold text-success">₱${subtotal.toFixed(2)}</div>
                            <div class="qty-controls">
                                <button type="button" class="qty-btn btn-outline-danger" onclick="updateQuantity(${index}, -1)">−</button>
                                <span class="mx-2 fw-bold">${item.quantity}</span>
                                <button type="button" class="qty-btn btn-outline-success" onclick="updateQuantity(${index}, 1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        cartContainer.innerHTML = html;
        updateTotals();
    }

    // Update quantity
    window.updateQuantity = function(index, change) {
        if (cart[index]) {
            cart[index].quantity = Math.max(1, cart[index].quantity + change);
            if (cart[index].quantity === 0) cart.splice(index, 1);
            renderCart();
        }
    };

    // Update totals
    function updateTotals() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discountPercent = parseFloat(document.getElementById('discount-percent').value) || 0;
        const discountAmount = subtotal * (discountPercent / 100);
        const grandTotal = subtotal - discountAmount;

        document.getElementById('subtotal').textContent = `₱${subtotal.toFixed(2)}`;
        document.getElementById('discount-display').textContent = `₱${discountAmount.toFixed(2)}`;
        document.getElementById('grand-total').textContent = `₱${grandTotal.toFixed(2)}`;
        document.getElementById('total_amount').value = subtotal.toFixed(2);
        document.getElementById('final_amount').value = grandTotal.toFixed(2);

        document.getElementById('checkout-btn').disabled = grandTotal === 0;
    }

    // Events
    document.getElementById('discount-percent').addEventListener('input', updateTotals);
    document.getElementById('clear-cart').addEventListener('click', () => {
        cart = [];
        renderCart();
    });

    // Form submit
    document.getElementById('pos-form').addEventListener('submit', function(e) {
        if (cart.length === 0) {
            e.preventDefault();
            alert('Please add items to cart first!');
            return false;
        }
        
        // Add cart items to form data
        let itemsHtml = '';
        cart.forEach((item, index) => {
            itemsHtml += `<input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                          <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                          <input type="hidden" name="items[${index}][price]" value="${item.price}">
                          <input type="hidden" name="items[${index}][subtotal]" value="${item.price * item.quantity}">`;
        });
        this.insertAdjacentHTML('beforeend', itemsHtml);
    });
});
</script>

@endsection
