@extends('core::layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Welcome</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded border">
            <div class="text-gray-600">Vacation Requests</div>
            <div class="text-3xl font-bold mt-2">—</div>
        </div>

        <div class="bg-white p-4 rounded border">
            <div class="text-gray-600">GL Journals</div>
            <div class="text-3xl font-bold mt-2">—</div>
        </div>
    </div>
@endsection
