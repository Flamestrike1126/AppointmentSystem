@extends('admin.layouts.app')
@section('page-title', 'Clinic Updates')
@section('title', 'Clinic Updates')

@section('content')

@if(session('success'))
  <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800">
    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
  </div>
@endif

@if($errors->any())
  <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800">
    <div class="font-bold mb-2"><i class="fas fa-triangle-exclamation mr-2"></i>Please fix the errors:</div>
    <ul class="list-disc pl-6 space-y-1 text-sm">
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="max-w-6xl mx-auto space-y-6">

  {{-- HEADER --}}
  <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-black text-slate-900 flex items-center gap-2">
        <i class="fas fa-bullhorn text-indigo-600"></i>
        Clinic Updates
      </h1>
      <p class="text-sm text-slate-500 mt-1">Post announcements and updates for your clinic.</p>
    </div>
  </div>

  {{-- CREATE FORM --}}
  <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
      <div class="font-extrabold text-slate-900">
        <i class="fas fa-plus mr-2 text-indigo-600"></i> Add New Update
      </div>
      <div class="text-xs text-slate-500">Shown to clients</div>
    </div>

    <form method="POST" action="{{ route('admin.clinic_updates.store') }}" class="p-6 space-y-4">
      @csrf

      <div>
        <label class="text-sm font-bold text-slate-700">Title</label>
        <input
          type="text"
          name="title"
          class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
          placeholder="e.g. Holiday Schedule"
          required
        >
      </div>

      <div>
        <label class="text-sm font-bold text-slate-700">Content</label>
        <textarea
          name="content"
          rows="4"
          class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
          placeholder="Write your announcement..."
          required
        ></textarea>
      </div>

      <div class="flex gap-3 pt-2">
        <button
          class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-extrabold hover:bg-indigo-700 shadow"
        >
          <i class="fas fa-save mr-2"></i> Save Update
        </button>
      </div>
    </form>
  </div>

  {{-- LIST --}}
  <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
      <div class="font-extrabold text-slate-900">
        <i class="fas fa-list mr-2 text-indigo-600"></i> Existing Updates
      </div>
      <div class="text-xs text-slate-500">{{ $updates->count() ?? count($updates) }} total</div>
    </div>

    <div class="p-6 space-y-4">

      @forelse($updates as $update)
        @php
          $created = $update->created_at; // Carbon|null
          $updated = $update->updated_at; // Carbon|null

          // ✅ Only show Edited/Updated if it's clearly edited (avoid timestamp precision issues)
          $edited = $created && $updated && $updated->diffInSeconds($created) > 5;
        @endphp

        <div class="rounded-3xl border border-slate-200 bg-slate-50/60 overflow-hidden">

          {{-- Header row --}}
          <div class="p-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 border-b border-slate-200 bg-white">
            <div class="min-w-0">
              <div class="text-lg font-black text-slate-900 truncate">
                {{ $update->title }}
              </div>

              <div class="mt-2 flex flex-wrap items-center gap-2">
                {{-- Created date --}}
                <div class="text-xs text-slate-500 flex items-center gap-1">
                  <i class="fas fa-calendar"></i>
                  <span>Created: {{ $created?->format('M d, Y h:i A') }}</span>
                </div>

                {{-- ✅ ONLY when edited --}}
                @if($edited)
                  <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-extrabold">
                    Edited
                  </span>

                  <div class="text-xs text-slate-500 flex items-center gap-1">
                    <i class="fas fa-clock"></i>
                    <span>Updated: {{ $updated?->format('M d, Y h:i A') }}</span>
                  </div>
                @endif
              </div>
            </div>

            <div class="flex gap-2">
              <button
                type="button"
                class="px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 font-bold hover:bg-indigo-100"
                onclick="toggleEdit('{{ $update->id }}')"
              >
                <i class="fas fa-pen mr-1"></i> Edit
              </button>

              <form method="POST" action="{{ route('admin.clinic_updates.destroy', $update) }}"
                    onsubmit="return confirm('Delete this update?')">
                @csrf
                @method('DELETE')
                <button class="px-4 py-2 rounded-xl bg-rose-50 text-rose-700 font-bold hover:bg-rose-100">
                  <i class="fas fa-trash mr-1"></i> Delete
                </button>
              </form>
            </div>
          </div>

          {{-- Content preview --}}
          <div class="p-4">
            <div class="text-slate-700 whitespace-pre-line">
              {{ $update->content }}
            </div>
          </div>

          {{-- Edit Form (collapsed by default) --}}
          <div id="edit-{{ $update->id }}" class="hidden p-4 border-t border-slate-200 bg-white">
            <form method="POST" action="{{ route('admin.clinic_updates.update', $update) }}" class="space-y-3">
              @csrf
              @method('PUT')

              <div>
                <label class="text-sm font-bold text-slate-700">Title</label>
                <input
                  type="text"
                  name="title"
                  class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
                  value="{{ $update->title }}"
                  required
                >
              </div>

              <div>
                <label class="text-sm font-bold text-slate-700">Content</label>
                <textarea
                  name="content"
                  rows="3"
                  class="mt-1 w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300"
                  required
                >{{ $update->content }}</textarea>
              </div>

              <div class="flex gap-3 pt-1">
                <button class="px-6 py-3 rounded-2xl bg-emerald-600 text-white font-extrabold hover:bg-emerald-700">
                  <i class="fas fa-check mr-2"></i> Update
                </button>

                <button type="button"
                  class="px-6 py-3 rounded-2xl bg-slate-100 text-slate-800 font-extrabold hover:bg-slate-200"
                  onclick="toggleEdit('{{ $update->id }}')"
                >
                  Cancel
                </button>
              </div>

            </form>
          </div>

        </div>
      @empty
        <div class="text-center py-10 text-slate-500">
          <i class="fas fa-bullhorn text-4xl opacity-40 mb-3"></i>
          <div class="font-bold">No clinic updates yet.</div>
          <div class="text-sm">Create your first announcement above.</div>
        </div>
      @endforelse

    </div>
  </div>

</div>

<script>
  function toggleEdit(id){
    const el = document.getElementById('edit-' + id);
    if(!el) return;
    el.classList.toggle('hidden');
  }
</script>

@endsection

