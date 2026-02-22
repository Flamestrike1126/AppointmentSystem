<div class="space-y-5">

  {{-- Success Message --}}
  @if (session()->has('success'))
    <div class="rounded-xl border px-4 py-3 text-sm"
         style="border-color: var(--border); background: rgba(34,197,94,.10); color: var(--text);">
      <div class="font-semibold">Success</div>
      <div class="mt-1" style="color: var(--muted);">{{ session('success') }}</div>
    </div>
  @endif

  {{-- Form Card --}}
  <div class="card rounded-2xl p-4 sm:p-5">
    <div class="flex items-center justify-between gap-3 mb-4">
      <div>
        <div class="text-base font-semibold">Block a date</div>
        <div class="text-xs" style="color: var(--muted);">Prevent appointments on selected dates.</div>
      </div>
    </div>

    <form wire:submit.prevent="save" class="grid grid-cols-1 md:grid-cols-12 gap-3">
      {{-- Date --}}
      <div class="md:col-span-4">
        <label class="text-xs font-medium" style="color: var(--muted);">Date</label>
        <input type="date"
               wire:model.defer="date"
               class="mt-1 w-full rounded-xl px-3 py-2 border outline-none focus:ring-4"
               style="background: var(--bg); border-color: var(--border); color: var(--text); box-shadow:none;"
               onfocus="this.style.boxShadow='0 0 0 4px var(--ring)'"
               onblur="this.style.boxShadow='none'">
        @error('date')
          <div class="mt-1 text-xs text-rose-500">{{ $message }}</div>
        @enderror
      </div>

      {{-- Reason --}}
      <div class="md:col-span-5">
        <label class="text-xs font-medium" style="color: var(--muted);">Reason (optional)</label>
        <input type="text"
               wire:model.defer="reason"
               placeholder="e.g., Doctor on leave"
               class="mt-1 w-full rounded-xl px-3 py-2 border outline-none focus:ring-4"
               style="background: var(--bg); border-color: var(--border); color: var(--text);"
               onfocus="this.style.boxShadow='0 0 0 4px var(--ring)'"
               onblur="this.style.boxShadow='none'">
      </div>

      {{-- Button --}}
      <div class="md:col-span-3 flex items-end">
        <button type="submit"
                class="w-full rounded-xl px-4 py-2.5 text-sm font-semibold text-white transition
                       bg-rose-500 hover:bg-rose-600 active:scale-[0.99]">
          <i class="fas fa-ban mr-2"></i> Block Date
        </button>
      </div>
    </form>
  </div>

  {{-- LIST --}}
  <div class="card rounded-2xl overflow-hidden">
    <div class="px-4 sm:px-5 py-4 border-b" style="border-color: var(--border);">
      <div class="text-base font-semibold">Blocked dates</div>
      <div class="text-xs mt-1" style="color: var(--muted);">Manage dates that are not available for booking.</div>
    </div>

    {{-- Desktop table --}}
    <div class="hidden md:block">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left" style="color: var(--muted);">
            <th class="px-5 py-3 font-semibold">Date</th>
            <th class="px-5 py-3 font-semibold">Reason</th>
            <th class="px-5 py-3 font-semibold w-[140px]">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($blockedDates as $item)
            <tr class="border-t" style="border-color: var(--border);">
              <td class="px-5 py-3 font-medium">
                {{ \Carbon\Carbon::parse($item->date)->format('M d, Y') }}
              </td>
              <td class="px-5 py-3" style="color: var(--muted);">
                {{ $item->reason ?? '—' }}
              </td>
              <td class="px-5 py-3">
                <button wire:click="delete({{ $item->id }})"
                        class="w-full rounded-xl px-3 py-2 text-xs font-semibold border transition
                               hover:bg-rose-50"
                        style="border-color: var(--border); color:#ef4444;">
                  Unblock
                </button>
              </td>
            </tr>
          @empty
            <tr class="border-t" style="border-color: var(--border);">
              <td colspan="3" class="px-5 py-10 text-center text-sm" style="color: var(--muted);">
                No blocked dates
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Mobile cards --}}
    <div class="md:hidden divide-y" style="border-color: var(--border);">
      @forelse($blockedDates as $item)
        <div class="p-4">
          <div class="flex items-start justify-between gap-3">
            <div>
              <div class="text-sm font-semibold">
                {{ \Carbon\Carbon::parse($item->date)->format('M d, Y') }}
              </div>
              <div class="text-xs mt-1" style="color: var(--muted);">
                {{ $item->reason ?? '—' }}
              </div>
            </div>

            <button wire:click="delete({{ $item->id }})"
                    class="shrink-0 rounded-xl px-3 py-2 text-xs font-semibold border transition"
                    style="border-color: var(--border); color:#ef4444;"
                    onmouseover="this.style.background='rgba(239,68,68,.08)'"
                    onmouseout="this.style.background='transparent'">
              Unblock
            </button>
          </div>
        </div>
      @empty
        <div class="p-8 text-center text-sm" style="color: var(--muted);">
          No blocked dates
        </div>
      @endforelse
    </div>
  </div>

</div>
