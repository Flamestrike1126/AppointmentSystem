@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(isset($images) && count($images) > 0)
        <div class="row">
            @foreach($images as $img)
                <div class="col-md-3 mb-4">
                    <div class="card">
                        <!-- Display the image -->
                        <img src="{{ asset('storage/'.$img->image_path) }}" 
                             class="card-img-top rounded" 
                             style="object-fit:cover;height:200px;"
                             id="tryonImage-{{ $img->id }}" />

                        <div class="card-body text-center d-flex justify-content-around">
                            <!-- Delete Form -->
                            <form action="{{ route('tryon.gallery.delete', $img->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>

                            <!-- Save Button -->
                            <button class="btn btn-success btn-sm" onclick="downloadImage('{{ $img->id }}')">
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center">No saved images yet.</p>
    @endif
</div>

<script>
function downloadImage(id) {
    const img = document.getElementById('tryonImage-' + id);
    const a = document.createElement('a');
    a.href = img.src;
    a.download = 'tryon-image-' + id + '.png'; // filename can be dynamic
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}   
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
</script>

@endsection

 
