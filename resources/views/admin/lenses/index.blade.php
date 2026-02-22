@extends('admin.layouts.app')

@section('page-title', 'Lenses')
@section('title', 'Lenses')

@section('content')

@if(session('success'))
  <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800">
    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
  </div>
@endif
@if(session('error'))
  <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800">
    <i class="fas fa-triangle-exclamation mr-2"></i>{{ session('error') }}
  </div>
@endif
@if($errors->any())
  <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800">
    <div class="font-black mb-2">Please fix the errors:</div>
    <ul class="list-disc pl-6 space-y-1 text-sm">
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="max-w-7xl mx-auto space-y-6">

  {{-- HEADER --}}
  <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-black text-slate-900 flex items-center gap-2">
        <i class="fas fa-bullseye text-indigo-600"></i>
        Lenses Management
      </h1>
      <p class="text-sm text-slate-500 mt-1">Manage your lens inventory (add / search / delete)</p>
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
	        <input id="lensSearch" type="text"
	          class="pl-11 pr-4 py-3 rounded-2xl border border-slate-200 bg-white w-full sm:w-80 focus:outline-none focus:ring-2 focus:ring-indigo-300"
	          placeholder="Search by type / brand / material..."
	        />
	      </div>

	      <div class="flex items-center gap-2">
	        <a href="{{ route('admin.lenses.index') }}"
	           class="px-3 py-2 rounded-xl border text-xs font-extrabold transition
	           {{ ($stockFilter ?? 'all') === 'all' ? 'bg-indigo-50 border-indigo-200 text-indigo-700' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
	          All Items
	        </a>
	        <a href="{{ route('admin.lenses.index', ['stock_filter' => 'low']) }}"
	           class="px-3 py-2 rounded-xl border text-xs font-extrabold transition
	           {{ ($stockFilter ?? 'all') === 'low' ? 'bg-amber-50 border-amber-200 text-amber-700' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
	          Low Stock ({{ $lowStockCount ?? 0 }})
	        </a>
	      </div>

	      <button type="button" onclick="openLensModal()"
	        class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow">
	        <i class="fas fa-plus mr-2"></i>Add Lens
	      </button>
    </div>
  </div>

  {{-- GRID --}}
  <div id="lensesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @forelse($lenses as $lens)
      @php
        $qty = (int) ($lens->quantity ?? 0);
        $isOut = $qty <= 0;
        $isLow = !$isOut && $qty <= ($lowStockThreshold ?? 10);
      @endphp
      <div class="lens-card bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl transition-all overflow-hidden"
           data-search="{{ strtolower(($lens->type ?? '').' '.($lens->brand ?? '').' '.($lens->material ?? '').' '.($lens->power ?? '')) }}">

        <div class="p-4 space-y-3">
          <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
              <div class="font-black text-slate-900 truncate">
                {{ $lens->type }}
              </div>
              <div class="text-sm text-slate-500 truncate">
                {{ $lens->brand }} • {{ $lens->material }}
              </div>
            </div>

            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold whitespace-nowrap
              {{ $isOut ? 'bg-rose-50 border border-rose-200 text-rose-700' : ($isLow ? 'bg-amber-50 border border-amber-200 text-amber-700' : 'bg-emerald-50 border border-emerald-200 text-emerald-700') }}">
              {{ $qty }} pcs{{ $isOut ? ' (Out)' : ($isLow ? ' (Low)' : '') }}
            </span>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-3">
              <div class="text-[11px] font-bold text-slate-500 uppercase">Power</div>
              <div class="text-sm font-black text-slate-900 mt-1">{{ $lens->power }}</div>
            </div>
            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-3">
              <div class="text-[11px] font-bold text-slate-500 uppercase">Price</div>
              <div class="text-sm font-black text-indigo-700 mt-1">₱{{ number_format($lens->price, 2) }}</div>
            </div>
          </div>

          <form method="POST" action="{{ route('admin.lenses.delete', $lens->id) }}"
                onsubmit="return confirm('Delete this lens?')">
            @csrf
            @method('DELETE')
            <button type="submit"
              class="w-full px-4 py-2.5 rounded-2xl bg-rose-50 text-rose-700 font-extrabold hover:bg-rose-100 border border-rose-200">
              <i class="fas fa-trash mr-2"></i>Delete
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="col-span-full bg-white rounded-3xl border border-slate-200 p-10 text-center">
        <i class="fas fa-circle-info text-5xl text-slate-300 mb-4"></i>
        @if(($stockFilter ?? 'all') === 'low')
          <div class="text-xl font-black text-slate-800">No low-stock lenses</div>
          <div class="text-slate-500 mt-1">All lens items are above the {{ $lowStockThreshold ?? 10 }} pcs threshold.</div>
          <a href="{{ route('admin.lenses.index') }}"
             class="inline-flex mt-5 px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow">
            <i class="fas fa-list mr-2"></i>Back to All Items
          </a>
        @else
          <div class="text-xl font-black text-slate-800">No lenses found</div>
          <div class="text-slate-500 mt-1">Add your first lens to start tracking inventory.</div>
          <button type="button" onclick="openLensModal()"
            class="mt-5 px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow">
            <i class="fas fa-plus mr-2"></i>Add First Lens
          </button>
        @endif
      </div>
    @endforelse
  </div>

  {{-- PAGINATION --}}
  <div class="bg-white rounded-3xl border border-slate-200 p-4 flex justify-center">
    {{ $lenses->links() }}
  </div>
</div>

{{-- MODAL (Tailwind) --}}
<div id="lensModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 p-4">
  <div class="w-full max-w-xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
      <div class="font-black text-slate-900 text-lg">
        <i class="fas fa-plus-circle text-indigo-600 mr-2"></i> Add New Lens
      </div>
      <button type="button" onclick="closeLensModal()" class="p-2 rounded-xl hover:bg-slate-100">
        <i class="fas fa-xmark text-slate-500"></i>
      </button>
    </div>

    <form action="{{ route('admin.lenses.store') }}" method="POST">
      @csrf

      <div class="p-6 space-y-4">
        <div>
          <label class="text-sm font-extrabold text-slate-700">Lens Type <span class="text-rose-500">*</span></label>
          <input type="text" name="type" required
            class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
            placeholder="e.g. Single Vision, Progressive, Plano"
            value="{{ old('type') }}"
          >
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-sm font-extrabold text-slate-700">Brand <span class="text-rose-500">*</span></label>
            <input type="text" name="brand" required
              class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
              placeholder="e.g. ORMA, Crizal"
              value="{{ old('brand') }}"
            >
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Material <span class="text-rose-500">*</span></label>
            <input type="text" name="material" required
              class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
              placeholder="e.g. CR-39, Polycarbonate"
              value="{{ old('material') }}"
            >
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="text-sm font-extrabold text-slate-700">Power <span class="text-rose-500">*</span></label>
            <input type="number" step="0.01" name="power" required
              class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
              placeholder="0.00"
              value="{{ old('power', 0) }}"
            >
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Price (₱) <span class="text-rose-500">*</span></label>
            <input type="number" step="0.01" min="0" name="price" required
              class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
              placeholder="0.00"
              value="{{ old('price') }}"
            >
          </div>

          <div>
            <label class="text-sm font-extrabold text-slate-700">Quantity <span class="text-rose-500">*</span></label>
            <input type="number" min="0" name="quantity" required
              class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
              placeholder="0"
              value="{{ old('quantity') }}"
            >
          </div>
        </div>
      </div>

      <div class="p-6 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-3">
        <button type="button" onclick="closeLensModal()"
          class="px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-800 font-extrabold hover:bg-slate-100">
          Cancel
        </button>
        <button type="submit"
          class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow">
          <i class="fas fa-check mr-2"></i> Save Lens
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  // Search filter
  document.getElementById('lensSearch')?.addEventListener('input', function(e){
    const q = (e.target.value || '').toLowerCase().trim();
    document.querySelectorAll('.lens-card').forEach(card => {
      const hay = card.getAttribute('data-search') || '';
      card.classList.toggle('hidden', q && !hay.includes(q));
    });
  });

  function openLensModal(){
    const m = document.getElementById('lensModal');
    m.classList.remove('hidden');
    m.classList.add('flex');
  }

  function closeLensModal(){
    const m = document.getElementById('lensModal');
    m.classList.add('hidden');
    m.classList.remove('flex');
  }

  // Close on outside click
  document.getElementById('lensModal')?.addEventListener('click', function(e){
    if(e.target === this) closeLensModal();
  });

  // Close on ESC
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape'){
      const m = document.getElementById('lensModal');
      if(m && !m.classList.contains('hidden')) closeLensModal();
    }
  });
</script>

@endsection
