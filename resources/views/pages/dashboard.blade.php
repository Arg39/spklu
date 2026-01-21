@extends('layouts.app')

@section('title', 'dashboard')
@section('body_class', 'dashboard')

{{-- Set active navigation key --}}
@section('active_nav', 'dashboard')

@push('styles')
@endpush

@section('content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
        <p>Welcome to the dashboard!</p>
    </div>
@endsection

@push('scripts')
@endpush
