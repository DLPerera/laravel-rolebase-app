@extends('layouts.app')

@section('title', 'Welcome to MyApp')

@section('content')
    <!-- Hero -->
    <section class="text-center py-20">
        <h1 class="text-4xl md:text-6xl font-extrabold mb-4">Build faster with Laravel + Tailwind</h1>
        <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto mb-6">
            A clean, responsive starter using Blade and Tailwind. Role-based dashboards and authentication included.
        </p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('register') }}" class="px-6 py-3 rounded-md bg-indigo-600 text-white font-medium">Get Started</a>
            <a href="{{ route('login') }}" class="px-6 py-3 rounded-md border border-gray-200">Login</a>
        </div>
    </section>

    <!-- Features -->
    <section class="py-16">
        <h2 class="text-2xl font-semibold text-center mb-8">Features</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 bg-white rounded-lg shadow">
                <h3 class="font-semibold mb-2">Authentication</h3>
                <p class="text-sm text-gray-600">Registration and login with role-based redirects.</p>
            </div>
            <div class="p-6 bg-white rounded-lg shadow">
                <h3 class="font-semibold mb-2">Responsive UI</h3>
                <p class="text-sm text-gray-600">Built with Tailwind — mobile-first and clean.</p>
            </div>
            <div class="p-6 bg-white rounded-lg shadow">
                <h3 class="font-semibold mb-2">Blade Components</h3>
                <p class="text-sm text-gray-600">Reusable layouts and components for fast development.</p>
            </div>
        </div>
    </section>
@endsection
