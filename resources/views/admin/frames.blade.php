@extends('admin.layouts.app')
@section('page-title', 'Frames')
@section('title', 'Frames')

@section('content')

@php
  function calcFinalPrice($price, $type, $value) {
      $price = (float)$price;
      $value = (float)$value;

      if (!$type || $type === 'none' || $value <= 0) return max($price, 0);

      if ($type === 'percent') return max($price - ($price * ($value / 100)), 0);
      if ($type === 'fixed') return max($price - $value, 0);

      return max($price, 0);
  }

  function isDiscountActive($frame) {
      $type = $frame->discount_type ?? 'none';
      $value = (float)($frame->discount_value ?? 0);
      if ($type === 'none' || $value <= 0 || empty($frame->discount_start_at) || empty($frame->discount_end_at)) {
          return false;
      }

      $today = now()->toDateString();
      $start = \Carbon\Carbon::parse($frame->discount_start_at)->toDateString();
      $end = \Carbon\Carbon::parse($frame->discount_end_at)->toDateString();
      return $today >= $start && $today <= $end;
  }
@endphp

@if(session('success'))
  <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800">
    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
  </div>
@endif

<div class="max-w-7xl mx-auto space-y-6">

  {{-- HEADER --}}
  <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-black text-slate-900 flex items-center gap-2">
        <i class="fas fa-glasses text-indigo-600"></i>
        Eyewear Frames Collection
      </h1>
      <p class="text-sm text-slate-500 mt-1">Manage your eyewear inventory</p>
      <p class="text-xs mt-2 {{ ($lowStockCount ?? 0) > 0 ? 'text-amber-700 font-bold' : 'text-slate-400' }}">
        Low-stock threshold: {{ $lowStockThreshold ?? 10 }} pcs
        @if(($lowStockCount ?? 0) > 0)
          | {{ $lowStockCount }} item(s) need restock
        @endif
      </p>
    </div>

	    <div class="flex flex-col sm:flex-row gap-3 sm:items-center">
	      <div class="relative">
	        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
	        <input id="frameSearch" type="text"
	          class="pl-11 pr-4 py-3 rounded-2xl border border-slate-200 bg-white w-full sm:w-80 focus:outline-none focus:ring-2 focus:ring-indigo-300"
	          placeholder="Search by brand / type..."
	        />
	      </div>

	      <div class="flex items-center gap-2">
	        <a href="{{ route('admin.frames') }}"
	           class="px-3 py-2 rounded-xl border text-xs font-extrabold transition
	           {{ ($stockFilter ?? 'all') === 'all' ? 'bg-indigo-50 border-indigo-200 text-indigo-700' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
	          All Items
	        </a>
	        <a href="{{ route('admin.frames', ['stock_filter' => 'low']) }}"
	           class="px-3 py-2 rounded-xl border text-xs font-extrabold transition
	           {{ ($stockFilter ?? 'all') === 'low' ? 'bg-amber-50 border-amber-200 text-amber-700' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
	          Low Stock ({{ $lowStockCount ?? 0 }})
	        </a>
	      </div>

	      <button type="button" onclick="openFrameModal()"
	        class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow">
	        <i class="fas fa-plus mr-2"></i>Add New Frame
	      </button>

      <button type="button" onclick="openAllDiscountModal()"
        class="px-6 py-3 rounded-2xl bg-amber-500 text-white font-extrabold hover:bg-amber-600 shadow">
        <i class="fas fa-tags mr-2"></i>Discount All Frames
      </button>
    </div>
  </div>

  {{-- GRID --}}
  <div id="framesContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @forelse($frames as $frame)
      @php
        $firstImage = $frame->colors->first()?->image_path;
        $discountType = $frame->discount_type ?? 'none';
        $discountValue = $frame->discount_value ?? 0;
        $final = calcFinalPrice($frame->price, $discountType, $discountValue);
        $hasDiscount = (isDiscountActive($frame) && $final < (float)$frame->price);
        $qty = (int) ($frame->quantity ?? 0);
        $isOut = $qty <= 0;
        $isLow = !$isOut && $qty <= ($lowStockThreshold ?? 10);
      @endphp

      <div class="frame-card bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl transition-all overflow-hidden"
           data-search="{{ strtolower(($frame->brand ?? '').' '.($frame->type ?? '')) }}">
        <div class="relative bg-slate-50">
          <img
            src="{{ $firstImage ? asset('storage/'.$firstImage) : asset('images/default.png') }}"
            alt="{{ $frame->brand }} {{ $frame->type }}"
            class="w-full h-56 object-contain p-3"
          />

          <div class="absolute top-3 left-3 flex gap-2">
            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-white border border-slate-200 text-slate-700">
              {{ $frame->colors->count() }} Colors
            </span>

            @if($hasDiscount)
              <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-rose-50 border border-rose-200 text-rose-700">
                @if($discountType === 'percent')
                  -{{ rtrim(rtrim(number_format($discountValue, 2), '0'), '.') }}%
                @else
                  -PHP {{ number_format($discountValue, 2) }}
                @endif
              </span>
            @endif
          </div>

          <div class="absolute top-3 right-3">
            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold
              {{ $isOut ? 'bg-rose-50 border border-rose-200 text-rose-700' : ($isLow ? 'bg-amber-50 border border-amber-200 text-amber-700' : 'bg-emerald-50 border border-emerald-200 text-emerald-700') }}">
              {{ $qty }} pcs{{ $isOut ? ' (Out)' : ($isLow ? ' (Low)' : '') }}
            </span>
          </div>
        </div>

        <div class="p-4 flex flex-col gap-3">
          <div class="min-w-0">
            <div class="font-black text-slate-900 truncate text-base">{{ $frame->brand }}</div>
            <div class="text-sm text-slate-500">{{ $frame->type }}</div>
          </div>

          {{-- PRICE --}}
          <div class="leading-tight">
            @if($hasDiscount)
              <div class="text-xs text-slate-400 line-through">PHP {{ number_format($frame->price, 2) }}</div>
              <div class="text-lg font-black text-indigo-700">PHP {{ number_format($final, 2) }}</div>
              <div class="text-[11px] text-amber-700 font-bold mt-1">
                Promo until {{ \Carbon\Carbon::parse($frame->discount_end_at)->format('M d, Y') }}
              </div>
            @else
              <div class="text-lg font-black text-indigo-700">PHP {{ number_format($frame->price, 2) }}</div>
            @endif
          </div>

          {{-- COLORS PREVIEW --}}
          @if($frame->colors->count() > 0)
            <div class="flex items-center gap-1">
              @foreach($frame->colors->take(5) as $color)
                <span class="w-5 h-5 rounded-full border border-white shadow"
                      style="background: {{ $color->color_code ?? '#ccc' }};"
                      title="{{ $color->color_name ?? 'Color' }}"></span>
              @endforeach
              @if($frame->colors->count() > 5)
                <span class="px-2 py-1 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-700">
                  +{{ $frame->colors->count() - 5 }}
                </span>
              @endif
            </div>
          @endif

          {{-- ACTIONS --}}
          <div class="flex flex-col gap-2">
            <button
              type="button"
              onclick="openEditFrame({{ $frame->id }})"
              class="w-full px-4 py-2.5 rounded-2xl bg-indigo-50 text-indigo-700 font-extrabold hover:bg-indigo-100 border border-indigo-200">
              <i class="fas fa-pen mr-2"></i>Edit
            </button>

            <form method="POST" action="{{ route('admin.frames.delete', $frame->id) }}"
                  onsubmit="return confirm('Delete this frame?')">
              @csrf
              @method('DELETE')
              <button class="w-full px-4 py-2.5 rounded-2xl bg-rose-50 text-rose-700 font-extrabold hover:bg-rose-100 border border-rose-200">
                <i class="fas fa-trash mr-2"></i>Delete
              </button>
            </form>
          </div>
        </div>
      </div>
    @empty
      <div class="col-span-full bg-white rounded-3xl border border-slate-200 p-10 text-center">
        <i class="fas fa-eye-slash text-5xl text-slate-300 mb-4"></i>
        @if(($stockFilter ?? 'all') === 'low')
          <div class="text-xl font-black text-slate-800">No low-stock frames</div>
          <div class="text-slate-500 mt-1">All frame items are above the {{ $lowStockThreshold ?? 10 }} pcs threshold.</div>
          <a href="{{ route('admin.frames') }}"
             class="inline-flex mt-5 px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow">
            <i class="fas fa-list mr-2"></i>Back to All Items
          </a>
        @else
          <div class="text-xl font-black text-slate-800">No frames found</div>
          <div class="text-slate-500 mt-1">Get started by adding your first eyewear frame.</div>
          <button type="button" onclick="openFrameModal()"
            class="mt-5 px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow">
            <i class="fas fa-plus mr-2"></i>Add First Frame
          </button>
        @endif
      </div>
    @endforelse
  </div>

  {{-- PAGINATION --}}
  @if($frames->hasPages())
    <div class="bg-white rounded-3xl border border-slate-200 p-4 flex justify-center">
      {{ $frames->links() }}
    </div>
  @endif
</div>

{{-- ADD MODAL --}}
<div id="frameModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 p-4">
  <div class="w-full max-w-3xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
      <div class="font-black text-slate-900 text-lg">
        <i class="fas fa-plus-circle text-indigo-600 mr-2"></i> Add New Frame
      </div>
      <button type="button" onclick="closeFrameModal()" class="p-2 rounded-xl hover:bg-slate-100">
        <i class="fas fa-xmark text-slate-500"></i>
      </button>
    </div>

    <form id="addFrameForm" action="{{ route('admin.frames.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="p-6 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-sm font-extrabold text-slate-700">Frame Type *</label>
            <input type="text" name="type" required
              class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
              placeholder="Full Rim, Half Rim">
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Brand *</label>
            <input type="text" name="brand" required
              class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
              placeholder="Ray-Ban, Oakley">
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Price (PHP) *</label>
            <input id="priceInput" type="number" step="0.01" min="0" name="price" required
              class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
              value="0">
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Quantity *</label>
            <input type="number" min="0" name="quantity" required
              class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
              value="0">
          </div>
        </div>

        {{-- DISCOUNT --}}
        <div class="bg-slate-50 border border-slate-200 rounded-3xl p-4">
          <div class="font-black text-slate-900"><i class="fas fa-tag text-rose-500 mr-2"></i>Discount (Optional)</div>
          <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mt-3">
            <div>
              <label class="text-sm font-extrabold text-slate-700">Type</label>
              <select id="discountType" name="discount_type"
                class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="none">None</option>
                <option value="percent">Percent (%)</option>
                <option value="fixed">Fixed (PHP)</option>
              </select>
            </div>

            <div>
              <label class="text-sm font-extrabold text-slate-700">Value</label>
              <input id="discountValue" type="number" step="0.01" min="0" name="discount_value"
                class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-300"
                value="0">
            </div>

            <div>
              <label class="text-sm font-extrabold text-slate-700">Start Date</label>
              <input type="date" name="discount_start_at"
                class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>

            <div>
              <label class="text-sm font-extrabold text-slate-700">End Date</label>
              <input type="date" name="discount_end_at"
                class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-4">
              <div class="text-xs font-bold text-slate-500 uppercase">Final Price</div>
              <div id="finalPricePreview" class="text-xl font-black text-indigo-700">PHP 0.00</div>
            </div>
          </div>
        </div>

        <div>
          <label class="text-sm font-extrabold text-slate-700">Description</label>
          <textarea name="description" rows="3"
            class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"></textarea>
        </div>

        {{-- COLORS --}}
        <div class="border border-slate-200 rounded-3xl p-4">
          <div class="font-black text-slate-900 mb-3"><i class="fas fa-palette text-indigo-600 mr-2"></i>Frame Colors</div>

          <div id="colorInputs" class="space-y-3">
            <div class="color-input-group p-4 rounded-2xl border border-slate-200 bg-slate-50">
              <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-4">
                  <label class="text-xs font-bold text-slate-600">Color Name</label>
                  <input type="text" name="color_name[]" class="mt-1 w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white">
                </div>
                <div class="md:col-span-3">
                  <label class="text-xs font-bold text-slate-600">Color Code</label>
                  <input type="color" name="color_code[]" class="mt-1 w-full h-11 rounded-xl border border-slate-200 bg-white" value="#000000">
                </div>
                <div class="md:col-span-4">
                  <label class="text-xs font-bold text-slate-600">Image</label>
                  <input type="file" name="color_image[]" class="mt-1 w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white" accept="image/*">
                </div>
                <div class="md:col-span-1">
                  <button type="button" class="remove-color w-full h-11 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-black hover:bg-rose-100">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <button type="button" id="addColorBtn"
            class="mt-3 px-4 py-2.5 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-700 font-extrabold hover:bg-indigo-100">
            <i class="fas fa-plus mr-2"></i>Add Color
          </button>
        </div>
      </div>

      <div class="p-6 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-3">
        <button type="button" onclick="closeFrameModal()"
          class="px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-800 font-extrabold hover:bg-slate-100">
          Cancel
        </button>
        <button type="submit"
          class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow">
          <i class="fas fa-check mr-2"></i> Save Frame
        </button>
      </div>
    </form>
  </div>
</div>

{{-- EDIT MODAL --}}
<div id="editFrameModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 p-4">
  <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
      <div class="font-black text-slate-900 text-lg">
        <i class="fas fa-pen text-indigo-600 mr-2"></i> Edit Frame
      </div>
      <button type="button" onclick="closeEditFrameModal()" class="p-2 rounded-xl hover:bg-slate-100">
        <i class="fas fa-xmark text-slate-500"></i>
      </button>
    </div>

    <form id="editFrameForm" method="POST" class="p-6 space-y-4">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="text-sm font-extrabold text-slate-700">Type</label>
          <input id="ef_type" name="type" required class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-indigo-300">
        </div>

        <div>
          <label class="text-sm font-extrabold text-slate-700">Brand</label>
          <input id="ef_brand" name="brand" required class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-indigo-300">
        </div>

        <div>
          <label class="text-sm font-extrabold text-slate-700">Price (PHP)</label>
          <input id="ef_price" name="price" type="number" step="0.01" min="0" required class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-indigo-300">
        </div>

        <div>
          <label class="text-sm font-extrabold text-slate-700">Quantity</label>
          <input id="ef_quantity" name="quantity" type="number" min="0" required class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-indigo-300">
        </div>
      </div>

      <div class="bg-slate-50 border border-slate-200 rounded-3xl p-4">
        <div class="font-black text-slate-900 mb-2"><i class="fas fa-tag text-rose-500 mr-2"></i>Discount</div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-sm font-extrabold text-slate-700">Type</label>
            <select id="ef_discount_type" name="discount_type" class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-300">
              <option value="none">None</option>
              <option value="percent">Percent (%)</option>
              <option value="fixed">Fixed (PHP)</option>
            </select>
          </div>
          <div>
            <label class="text-sm font-extrabold text-slate-700">Value</label>
            <input id="ef_discount_value" name="discount_value" type="number" step="0.01" min="0" class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-300">
          </div>
          <div>
            <label class="text-sm font-extrabold text-slate-700">Start Date</label>
            <input id="ef_discount_start_at" name="discount_start_at" type="date" class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-300">
          </div>
          <div>
            <label class="text-sm font-extrabold text-slate-700">End Date</label>
            <input id="ef_discount_end_at" name="discount_end_at" type="date" class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-300">
          </div>
        </div>
      </div>

      <div>
        <label class="text-sm font-extrabold text-slate-700">Description</label>
        <textarea id="ef_description" name="description" rows="3" class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-indigo-300"></textarea>
      </div>

      <div class="flex justify-end gap-3">
        <button type="button" onclick="closeEditFrameModal()" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-800 font-extrabold hover:bg-slate-100">
          Cancel
        </button>
        <button type="submit" class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow">
          <i class="fas fa-check mr-2"></i>Update
        </button>
      </div>
    </form>
  </div>
</div>

{{-- GLOBAL DISCOUNT MODAL --}}
<div id="allDiscountModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 p-4">
  <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
      <div class="font-black text-slate-900 text-lg">
        <i class="fas fa-tags text-amber-500 mr-2"></i> Discount All Frames
      </div>
      <button type="button" onclick="closeAllDiscountModal()" class="p-2 rounded-xl hover:bg-slate-100">
        <i class="fas fa-xmark text-slate-500"></i>
      </button>
    </div>

    <form method="POST" action="{{ route('admin.frames.discount_all') }}" class="p-6 space-y-4">
      @csrf
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="text-sm font-extrabold text-slate-700">Type</label>
          <select name="discount_type" required class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-300">
            <option value="percent">Percent (%)</option>
            <option value="fixed">Fixed (PHP)</option>
            <option value="none">Clear Discount</option>
          </select>
        </div>
        <div>
          <label class="text-sm font-extrabold text-slate-700">Value</label>
          <input name="discount_value" type="number" step="0.01" min="0" value="0"
            class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-300">
        </div>
        <div>
          <label class="text-sm font-extrabold text-slate-700">Start Date</label>
          <input name="discount_start_at" type="date"
            class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-300">
        </div>
        <div>
          <label class="text-sm font-extrabold text-slate-700">End Date</label>
          <input name="discount_end_at" type="date"
            class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-300">
        </div>
      </div>

      <div>
        <label class="text-sm font-extrabold text-slate-700">Clinic Update Note (Optional)</label>
        <textarea name="announcement_note" rows="3"
          class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-indigo-300"
          placeholder="Optional note shown in clinic updates..."></textarea>
      </div>

      <div class="flex justify-end gap-3">
        <button type="button" onclick="closeAllDiscountModal()" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-800 font-extrabold hover:bg-slate-100">
          Cancel
        </button>
        <button type="submit" class="px-6 py-3 rounded-2xl bg-amber-500 text-white font-extrabold hover:bg-amber-600 shadow">
          Apply to All Frames
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  // Search
  document.getElementById('frameSearch')?.addEventListener('input', function(e){
    const q = (e.target.value || '').toLowerCase().trim();
    document.querySelectorAll('.frame-card').forEach(card => {
      const hay = card.getAttribute('data-search') || '';
      card.classList.toggle('hidden', q && !hay.includes(q));
    });
  });

  // Add Modal
  function openFrameModal(){
    const m = document.getElementById('frameModal');
    m.classList.remove('hidden'); m.classList.add('flex');
    setFinalPreview();
  }
  function closeFrameModal(){
    const m = document.getElementById('frameModal');
    m.classList.add('hidden'); m.classList.remove('flex');
  }

  function openAllDiscountModal(){
    const m = document.getElementById('allDiscountModal');
    m?.classList.remove('hidden');
    m?.classList.add('flex');
  }

  function closeAllDiscountModal(){
    const m = document.getElementById('allDiscountModal');
    m?.classList.add('hidden');
    m?.classList.remove('flex');
  }

  // Discount preview
  const priceInput = document.getElementById('priceInput');
  const discountType = document.getElementById('discountType');
  const discountValue = document.getElementById('discountValue');
  const finalPreview = document.getElementById('finalPricePreview');

  function setFinalPreview(){
    const p = parseFloat(priceInput?.value || '0') || 0;
    const t = discountType?.value || 'none';
    const v = parseFloat(discountValue?.value || '0') || 0;
    let final = p;

    if (t === 'percent' && v > 0) final = p - (p * (v/100));
    if (t === 'fixed' && v > 0) final = p - v;
    if (final < 0) final = 0;

    if (finalPreview) finalPreview.textContent = `PHP ${final.toFixed(2)}`;
  }

  [priceInput, discountType, discountValue].forEach(el => {
    el?.addEventListener('input', setFinalPreview);
    el?.addEventListener('change', setFinalPreview);
  });

  // Add Color Row
  document.getElementById('addColorBtn')?.addEventListener('click', function(){
    const wrap = document.getElementById('colorInputs');
    const div = document.createElement('div');
    div.className = 'color-input-group p-4 rounded-2xl border border-slate-200 bg-slate-50';
    div.innerHTML = `
      <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-4">
          <label class="text-xs font-bold text-slate-600">Color Name</label>
          <input type="text" name="color_name[]" class="mt-1 w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white">
        </div>
        <div class="md:col-span-3">
          <label class="text-xs font-bold text-slate-600">Color Code</label>
          <input type="color" name="color_code[]" class="mt-1 w-full h-11 rounded-xl border border-slate-200 bg-white" value="#000000">
        </div>
        <div class="md:col-span-4">
          <label class="text-xs font-bold text-slate-600">Image</label>
          <input type="file" name="color_image[]" class="mt-1 w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white" accept="image/*">
        </div>
        <div class="md:col-span-1">
          <button type="button" class="remove-color w-full h-11 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-black hover:bg-rose-100">
            <i class="fas fa-trash"></i>
          </button>
        </div>
      </div>
    `;
    wrap.appendChild(div);
  });

  document.addEventListener('click', function(e){
    if(e.target.closest('.remove-color')){
      e.target.closest('.color-input-group')?.remove();
    }
  });

  // ✅ AJAX submit Add
  document.getElementById('addFrameForm')?.addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch(this.action, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
      body: formData
    })
    .then(r => r.json())
    .then(d => d.success ? window.location.reload() : alert('Save failed'))
    .catch(() => alert('Network error'));
  });

  // Edit Modal
  function openEditFrameModal(){
    const m = document.getElementById('editFrameModal');
    m.classList.remove('hidden'); m.classList.add('flex');
  }
  function closeEditFrameModal(){
    const m = document.getElementById('editFrameModal');
    m.classList.add('hidden'); m.classList.remove('flex');
  }

  async function openEditFrame(id){
    const res = await fetch(`/admin/frames/${id}/edit`);
    const data = await res.json();

    document.getElementById('ef_type').value = data.type ?? '';
    document.getElementById('ef_brand').value = data.brand ?? '';
    document.getElementById('ef_price').value = data.price ?? 0;
    document.getElementById('ef_quantity').value = data.quantity ?? 0;
    document.getElementById('ef_description').value = data.description ?? '';
    document.getElementById('ef_discount_type').value = data.discount_type ?? 'none';
    document.getElementById('ef_discount_value').value = data.discount_value ?? 0;
    document.getElementById('ef_discount_start_at').value = data.discount_start_at ?? '';
    document.getElementById('ef_discount_end_at').value = data.discount_end_at ?? '';

    const form = document.getElementById('editFrameForm');
    form.action = `/admin/frames/${id}`;

    openEditFrameModal();
  }

  // ✅ AJAX submit Edit
  document.getElementById('editFrameForm')?.addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch(this.action, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
      body: formData
    })
    .then(r => r.json())
    .then(d => d.success ? window.location.reload() : alert('Update failed'))
    .catch(() => alert('Network error'));
  });

  // Close on outside click
  document.getElementById('frameModal')?.addEventListener('click', function(e){ if(e.target === this) closeFrameModal(); });
  document.getElementById('editFrameModal')?.addEventListener('click', function(e){ if(e.target === this) closeEditFrameModal(); });
  document.getElementById('allDiscountModal')?.addEventListener('click', function(e){ if(e.target === this) closeAllDiscountModal(); });

  // ESC
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape'){
      if(!document.getElementById('frameModal').classList.contains('hidden')) closeFrameModal();
      if(!document.getElementById('editFrameModal').classList.contains('hidden')) closeEditFrameModal();
      if(!document.getElementById('allDiscountModal').classList.contains('hidden')) closeAllDiscountModal();
    }
  });
</script>

@endsection

