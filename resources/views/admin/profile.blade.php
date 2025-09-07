@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow max-w-md">
        <h3 class="text-xl font-semibold mb-4">Profile</h3>
        <div class="space-y-2">
            <div><strong>Name:</strong> {{ $user->name }}</div>
            <div><strong>Email:</strong> {{ $user->email }}</div>
            <div><strong>Role:</strong> {{ ucfirst($user->role) }}</div>
        </div>
    </div>
@endsection
