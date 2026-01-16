@extends('admin.layouts.app')

@section('content')
    <div class="container py-4">
        <h3 class="mb-4">Blocked Dates Management</h3>

        @livewire('admin.blocked-dates')
    </div>
@endsection
