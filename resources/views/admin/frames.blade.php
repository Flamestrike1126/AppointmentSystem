    @extends('admin.layouts.app')

    @section('content')
    <div class="container mt-5">
        <h2 class="fw-bold mb-4">👓 Eyewear Frames Collection</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-dark" id="addFrameBtn"><i class="bi bi-plus-lg"></i> Add Frame</button>
        </div>

        <div class="row" id="framesContainer">
            @foreach($frames as $frame)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 rounded-4 p-3">
                    @php
                        $firstImage = $frame->colors->first()?->image_path;
                    @endphp
                    <img src="{{ $firstImage ? asset('storage/'.$firstImage) : asset('images/default.png') }}" 
                        class="card-img-top rounded-3 mb-2" style="height:250px;object-fit:contain;background:#fafafa;">

                    <div class="card-body text-center">
                        <h5 class="fw-bold">{{ $frame->brand }}</h5>
                        <p class="text-muted small mb-1">{{ $frame->type }}</p>
                        <p class="mb-1">₱{{ number_format($frame->price,2) }}</p>
                        <div>
                            @foreach($frame->colors as $color)
                                <span class="d-inline-block rounded-circle border"
                                    style="background:{{ $color->color_name ?? '#ccc' }};
                                            width:18px;height:18px;margin:0 2px;">
                                </span>
                            @endforeach
                        </div>
                        <div class="mt-3">
                            <form method="POST" action="{{ route('admin.frames.delete', $frame->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $frames->links() }}
        </div>
    </div>

    {{-- ✅ Popup Modal --}}
    <div id="framePopup" class="position-fixed top-0 start-0 w-100 h-100 justify-content-center align-items-center" 
        style="background:rgba(0,0,0,0.5); display:none; z-index:9999;">
        <div id="popupContent" class="bg-white rounded-4 p-4" style="width:450px; position:relative;">
            <button id="closePopup" type="button" class="btn-close position-absolute top-0 end-0 m-3"></button>
            <h4 class="mb-3">Add Frame</h4>

            <form id="addFrameForm" action="{{ route('admin.frames.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="frame_id">

                <input type="text" name="type" class="form-control mb-2" placeholder="Type" required>
                <input type="text" name="brand" class="form-control mb-2" placeholder="Brand" required>
                <input type="number" step="0.01" name="price" class="form-control mb-2" placeholder="Price" required>
                <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
                <input type="number" name="quantity" class="form-control mb-3" placeholder="Quantity" required>

                <div class="color-section mb-2">
                    <div class="mb-2 d-flex gap-2">
                        <input type="text" name="color_name[]" placeholder="Color Name" class="form-control">
                        <input type="file" name="color_image[]" class="form-control">
                    </div>
                </div>

                <button type="button" class="btn btn-outline-secondary btn-sm mb-3" id="addColorBtn">Add Color</button>
                <button type="submit" class="btn btn-dark w-100">Save</button>
            </form>
        </div>
    </div>

    {{-- ✅ JavaScript --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const addFrameBtn = document.getElementById('addFrameBtn');
        const framePopup = document.getElementById('framePopup');
        const closePopup = document.getElementById('closePopup');
        const popupContent = document.getElementById('popupContent');
        const addColorBtn = document.getElementById('addColorBtn');
        const addFrameForm = document.getElementById('addFrameForm');

        // ✅ Open popup
        addFrameBtn.addEventListener('click', () => {
            framePopup.style.display = 'flex';
        });

        // ✅ Close when clicking close button
        closePopup.addEventListener('click', (e) => {
            e.preventDefault();
            framePopup.style.display = 'none';
        });

        // ✅ Close popup when clicking outside modal content
        framePopup.addEventListener('click', (e) => {
            if (!popupContent.contains(e.target)) {
                framePopup.style.display = 'none';
            }
        });

        // ✅ Add color input dynamically
        addColorBtn.addEventListener('click', () => {
            const section = document.querySelector('.color-section');
            const div = document.createElement('div');
            div.className = "mb-2 d-flex gap-2";
            div.innerHTML = `
                <input type="text" name="color_name[]" placeholder="Color Name" class="form-control">
                <input type="file" name="color_image[]" class="form-control">
            `;
            section.appendChild(div);
        });

        // ✅ Form submission via AJAX
        addFrameForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(addFrameForm);

            fetch(addFrameForm.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(response => {
                if (!response.ok) throw new Error('Error saving');
                return response.text();
            })
            .then(() => {
                alert('✅ Frame added successfully!');
                framePopup.style.display = 'none';
                addFrameForm.reset();
                location.reload();
            })
            .catch(err => {
                alert('❌ Failed to save frame.');
                console.error(err);
            });
        });
    });
    </script>
    @endsection
