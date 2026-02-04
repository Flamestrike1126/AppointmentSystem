@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h3 mb-0 fw-bold text-dark">
                        <i class="bi bi-eye me-2 text-primary"></i>
                        Eyewear Frames Collection
                    </h2>
                    <p class="text-muted mb-0">Manage your eyewear inventory</p>
                </div>
                <button class="btn btn-primary btn-lg px-4" data-bs-toggle="modal" data-bs-target="#frameModal">
                    <i class="bi bi-plus-lg me-2"></i>Add New Frame
                </button>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @elseif(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    </div>

    <div class="row g-4" id="framesContainer">
        @forelse($frames as $frame)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-shadow-lg rounded-3 overflow-hidden">
                    @php $firstImage = $frame->colors->first()?->image_path; @endphp
                    
                    <div class="position-relative overflow-hidden">
                        <img src="{{ $firstImage ? asset('storage/'.$firstImage) : asset('images/default.png') }}"
                             class="card-img-top" 
                             alt="{{ $frame->brand }} {{ $frame->type }} frame"
                             style="height: 220px; object-fit: contain; background: #f8f9fa;">
                        
                        <div class="position-absolute top-3 end-3">
                            <span class="badge bg-primary fs-2xs">{{ $frame->colors->count() }} Colors</span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <div class="mb-auto">
                            <h5 class="card-title fw-bold text-truncate mb-2" style="font-size: 1.1rem;">
                                {{ Str::limit($frame->brand, 25) }}
                            </h5>
                            <p class="text-muted small mb-2">{{ $frame->type }}</p>
                            
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="h5 mb-0 fw-bold text-primary">₱{{ number_format($frame->price, 2) }}</span>
                                <span class="badge bg-success fs-2xs">{{ $frame->quantity }} pcs</span>
                            </div>

                            @if($frame->colors->count() > 0)
                                <div class="colors-preview mb-3">
                                    @foreach($frame->colors->take(5) as $color)
                                        <span class="color-swatch me-1" 
                                              style="background: {{ $color->color_name ?? '#ccc' }};"
                                              title="{{ $color->color_name ?? 'Default' }}"></span>
                                    @endforeach
                                    @if($frame->colors->count() > 5)
                                        <span class="badge bg-secondary fs-2xs">+{{ $frame->colors->count() - 5 }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="mt-auto">
                            <form method="POST" action="{{ route('admin.frames.delete', $frame->id) }}" 
                                  class="delete-form" onsubmit="return confirm('Delete this frame?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                    <i class="bi bi-trash me-1"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 my-5">
                    <i class="bi bi-eye-slash display-1 text-muted mb-4"></i>
                    <h4 class="text-muted mb-3">No frames found</h4>
                    <p class="text-muted mb-4">Get started by adding your first eyewear frame.</p>
                    <button class="btn btn-primary btn-lg px-4" data-bs-toggle="modal" data-bs-target="#frameModal">
                        <i class="bi bi-plus-lg me-2"></i>Add First Frame
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    @if($frames->hasPages())
        <div class="row mt-5">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $frames->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    @endif
</div>

{{-- ADD/EDIT FRAME MODAL --}}
<div class="modal fade" id="frameModal" tabindex="-1" aria-labelledby="frameModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="frameModalLabel">
                    <i class="bi bi-plus-circle text-primary me-2"></i>Add New Frame
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="addFrameForm" action="{{ route('admin.frames.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Frame Type <span class="text-danger">*</span></label>
                            <input type="text" name="type" class="form-control @error('type') is-invalid @enderror" 
                                   placeholder="e.g., Full Rim, Half Rim" required value="{{ old('type') }}">
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Brand <span class="text-danger">*</span></label>
                            <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror" 
                                   placeholder="e.g., Ray-Ban, Oakley" required value="{{ old('brand') }}">
                            @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Price (₱) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" 
                                   placeholder="0.00" min="0" required value="{{ old('price') }}">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                   placeholder="0" min="0" required value="{{ old('quantity') }}">
                            @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="3" placeholder="Frame details, material, features...">{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="colors-section">
                        <label class="form-label fw-semibold mb-3 d-block">Frame Colors</label>
                        <div id="colorInputs">
                            <div class="color-input-group mb-3 p-3 border rounded-3 bg-light">
                                <div class="row align-items-end g-2">
                                    <div class="col-md-4">
                                        <input type="text" name="color_name[]" class="form-control" 
                                               placeholder="Color Name (e.g., Matte Black)">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="color" name="color_code[]" class="form-control form-control-color" 
                                               value="#000000" title="Color picker">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="file" name="color_image[]" class="form-control" accept="image/*">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-color" title="Remove">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="addColorBtn">
                            <i class="bi bi-plus me-1"></i>Add Color
                        </button>
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light rounded-bottom-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-2"></i>Save Frame
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.hover-shadow-lg {
    transition: all 0.3s ease;
}
.hover-shadow-lg:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
}
.color-swatch {
    display: inline-block;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    cursor: pointer;
}
.color-input-group {
    transition: all 0.2s ease;
}
.color-input-group:hover {
    background-color: #f0f8ff !important;
}
.fs-2xs {
    font-size: 0.65em;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add color input group
    document.getElementById('addColorBtn').addEventListener('click', function() {
        const colorInputs = document.getElementById('colorInputs');
        const newGroup = document.createElement('div');
        newGroup.className = 'color-input-group mb-3 p-3 border rounded-3 bg-light';
        newGroup.innerHTML = `
            <div class="row align-items-end g-2">
                <div class="col-md-4">
                    <input type="text" name="color_name[]" class="form-control" placeholder="Color Name">
                </div>
                <div class="col-md-4">
                    <input type="color" name="color_code[]" class="form-control form-control-color" value="#000000">
                </div>
                <div class="col-md-3">
                    <input type="file" name="color_image[]" class="form-control" accept="image/*">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-color" title="Remove">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
        colorInputs.appendChild(newGroup);
    });

    // Remove color input group
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-color')) {
            e.target.closest('.color-input-group').remove();
        }
    });

    // Form submission with AJAX
    document.getElementById('addFrameForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Saving...';
        submitBtn.disabled = true;

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to save frame'));
            }
        })
        .catch(error => {
            alert('Error: Failed to save frame. Please try again.');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
});
</script>
@endsection
