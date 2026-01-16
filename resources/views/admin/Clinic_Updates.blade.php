@extends('admin.layouts.app')

@section('title', 'Clinic Updates')

@section('content')
<div class="container">

    <h4 class="mb-4">Clinic Updates</h4>

    {{-- CREATE FORM --}}
    <div class="card mb-4">
        <div class="card-header">Add New Update</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.clinic_updates.store') }}">
                @csrf
                <div class="mb-3">
                    <input type="text" name="title" class="form-control" placeholder="Title" required>
                </div>

                <div class="mb-3">
                    <textarea name="content" class="form-control" rows="3" placeholder="Content" required></textarea>
                </div>

                <button class="btn btn-primary">Save</button>
            </form>
        </div>
    </div>

    {{-- LIST --}}
    <div class="card">
        <div class="card-header">Existing Updates</div>
        <div class="card-body">
            @foreach($updates as $update)
                <form method="POST" action="{{ route('admin.clinic_updates.update', $update) }}" class="border rounded p-3 mb-3">
                    @csrf
                    @method('PUT')

                    <input type="text" name="title" class="form-control mb-2" value="{{ $update->title }}" required>

                    <textarea name="content" class="form-control mb-2" rows="2" required>{{ $update->content }}</textarea>

                    <div class="d-flex gap-2">
                        <button class="btn btn-success btn-sm">Update</button>
                </form>

                <form method="POST" action="{{ route('admin.clinic_updates.destroy', $update) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this update?')">Delete</button>
                </form>
                    </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
