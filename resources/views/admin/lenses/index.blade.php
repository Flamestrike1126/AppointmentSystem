@extends('admin.layouts.app')

@section('content')
<div class="container mt-5">

    <h2 class="fw-bold mb-4">👓 Lenses Management</h2>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Add Lens Button --}}
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-dark" id="addLensBtn"><i class="bi bi-plus-lg"></i> Add Lens</button>
    </div>

    {{-- Lenses List --}}
    <div class="row">
        @foreach($lenses as $lens)
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <h5 class="fw-bold">{{ $lens->type }}</h5>
                <p class="text-muted mb-1">Brand: {{ $lens->brand }}</p>
                <p class="text-muted mb-1">Material: {{ $lens->material }}</p>
                <p class="mb-1">Power: {{ $lens->power }}</p>
                <p class="mb-1">Price: ₱{{ number_format($lens->price, 2) }}</p>
                <p class="mb-1">Quantity: {{ $lens->quantity }}</p>

                {{-- Delete Form --}}
                <form method="POST" action="{{ route('admin.lenses.delete', $lens->id) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm w-100 mt-2">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $lenses->links() }}
    </div>
</div>

{{-- Modal for Adding Lens --}}
<div id="lensPopup" class="position-fixed top-0 start-0 w-100 h-100 d-none justify-content-center align-items-center"
     style="background: rgba(0,0,0,0.5); z-index:9999;">

    <div class="bg-white rounded-4 p-4" style="width:420px; position:relative;">
        <button class="btn-close position-absolute top-0 end-0 m-3" id="closeLensPopup"></button>

        <h4 class="mb-3">Add New Lens</h4>

        <form action="{{ route('admin.lenses.store') }}" method="POST">
            @csrf
            <input type="text" name="type" class="form-control mb-2" placeholder="Lens Type (e.g. Single Vision Plano)" required>
            <input type="text" name="brand" class="form-control mb-2" placeholder="Brand (e.g. ORMA, Crizal)" required>
            <input type="text" name="material" class="form-control mb-2" placeholder="Material (e.g. CR-39)" required>
            <input type="number" name="power" value="0" class="form-control mb-2" placeholder="Power" required>
            <input type="number" step="0.01" name="price" class="form-control mb-2" placeholder="Price" required>
            <input type="number" name="quantity" class="form-control mb-3" placeholder="Quantity" required>
            <button type="submit" class="btn btn-dark w-100">Save</button>
        </form>
    </div>
</div>

{{-- Simple JS for modal --}}
<script>
document.getElementById("addLensBtn").onclick = () => {
    document.getElementById("lensPopup").classList.remove("d-none");
};

document.getElementById("closeLensPopup").onclick = () => {
    document.getElementById("lensPopup").classList.add("d-none");
};

document.getElementById("lensPopup").onclick = (e) => {
    if (e.target.id === "lensPopup") {
        document.getElementById("lensPopup").classList.add("d-none");
    }
};
</script>

@endsection
