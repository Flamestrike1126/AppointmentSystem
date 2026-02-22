@extends('admin.layouts.app')
@section('page-title', 'Services Management')

@section('content')

@if(session('success'))
<div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800">
    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800">
    <div class="font-bold mb-2">Please fix the errors:</div>
    <ul class="list-disc pl-6 text-sm">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">

    {{-- HEADER --}}
    <div class="p-6 flex flex-col lg:flex-row lg:justify-between gap-4">

        <div>
            <h2 class="text-2xl font-black text-slate-900">
                <i class="fas fa-hand-holding-medical mr-2 text-indigo-600"></i>
                Services
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Manage clinic services here.
            </p>
        </div>

        <div class="flex gap-3">
            <form method="GET" class="flex gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search service..."
                    class="px-4 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-indigo-300"
                >
                <button class="px-4 py-2 bg-slate-900 text-white rounded-xl font-bold">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <button onclick="openCreateModal()"
                class="px-5 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700">
                <i class="fas fa-plus mr-2"></i> Add Service
            </button>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto border-t border-slate-200">
        <table class="min-w-full">
            <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-4 text-left">Service ID</th>
                    <th class="px-6 py-4 text-left">Service Name</th>
                    <th class="px-6 py-4 text-left">Description</th>
                    <th class="px-6 py-4 text-left">Price</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($services as $service)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 font-bold">{{ $service->service_id }}</td>
                    <td class="px-6 py-4 font-semibold">{{ $service->service_name }}</td>
                    <td class="px-6 py-4 text-slate-600">
                        {{ $service->description ?: '—' }}
                    </td>
                    <td class="px-6 py-4 font-extrabold text-emerald-600">
                        ₱{{ number_format($service->price, 2) }}
                    </td>

                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">

                            {{-- EDIT --}}
                            <button
                                type="button"
                                onclick="openEditModal(this)"
                                data-id="{{ $service->id }}"
                                data-name="{{ $service->service_name }}"
                                data-description="{{ $service->description }}"
                                data-price="{{ $service->price }}"
                                class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-xl font-bold hover:bg-indigo-100"
                            >
                                <i class="fas fa-pen mr-1"></i> Edit
                            </button>

                            {{-- DELETE --}}
                            <form method="POST"
                                action="{{ route('admin.services.destroy', $service) }}"
                                onsubmit="return confirm('Delete this service?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="px-4 py-2 bg-rose-50 text-rose-700 rounded-xl font-bold hover:bg-rose-100">
                                    <i class="fas fa-trash mr-1"></i> Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                        No services yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-slate-200">
        {{ $services->links() }}
    </div>

</div>

{{-- CREATE MODAL --}}
<div id="createModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 z-[9999] p-4">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-200">

        <div class="p-6 border-b border-slate-200 flex justify-between">
            <h3 class="text-xl font-black">Add New Service</h3>
            <button onclick="closeCreateModal()"><i class="fas fa-xmark"></i></button>
        </div>

        <form method="POST" action="{{ route('admin.services.store') }}" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="text-sm font-bold">Service Name</label>
                <input name="service_name" required
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-slate-200 bg-slate-50">
            </div>

            <div>
                <label class="text-sm font-bold">Description</label>
                <textarea name="description" rows="3"
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-slate-200 bg-slate-50"></textarea>
            </div>

            <div>
                <label class="text-sm font-bold">Price</label>
                <input name="price" type="number" step="0.01" min="0" required
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-slate-200 bg-slate-50">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeCreateModal()"
                    class="flex-1 bg-slate-100 py-2 rounded-xl font-bold">
                    Cancel
                </button>
                <button class="flex-1 bg-indigo-600 text-white py-2 rounded-xl font-bold">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

{{-- EDIT MODAL --}}
<div id="editModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 z-[9999] p-4">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-200">

        <div class="p-6 border-b border-slate-200 flex justify-between">
            <h3 class="text-xl font-black">Edit Service</h3>
            <button onclick="closeEditModal()"><i class="fas fa-xmark"></i></button>
        </div>

        <form id="editForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="text-sm font-bold">Service Name</label>
                <input id="edit_name" name="service_name" required
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-slate-200 bg-slate-50">
            </div>

            <div>
                <label class="text-sm font-bold">Description</label>
                <textarea id="edit_description" name="description" rows="3"
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-slate-200 bg-slate-50"></textarea>
            </div>

            <div>
                <label class="text-sm font-bold">Price</label>
                <input id="edit_price" name="price" type="number" step="0.01" min="0" required
                    class="w-full mt-1 px-4 py-2 rounded-xl border border-slate-200 bg-slate-50">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeEditModal()"
                    class="flex-1 bg-slate-100 py-2 rounded-xl font-bold">
                    Cancel
                </button>
                <button class="flex-1 bg-indigo-600 text-white py-2 rounded-xl font-bold">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateModal(){
    document.getElementById('createModal').classList.remove('hidden');
    document.getElementById('createModal').classList.add('flex');
}
function closeCreateModal(){
    document.getElementById('createModal').classList.add('hidden');
}

function openEditModal(btn){
    const id = btn.dataset.id;
    document.getElementById('editForm').action = `/admin/services/${id}`;
    document.getElementById('edit_name').value = btn.dataset.name;
    document.getElementById('edit_description').value = btn.dataset.description;
    document.getElementById('edit_price').value = btn.dataset.price;

    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}
function closeEditModal(){
    document.getElementById('editModal').classList.add('hidden');
}
</script>

@endsection
