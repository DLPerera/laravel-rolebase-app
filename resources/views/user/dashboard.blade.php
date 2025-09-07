@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
    <div class="min-h-screen bg-gray-100 p-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Hello, {{ $user->name }}</h1>
            <a href="{{ route('user.profile') }}"
               class="mt-4 sm:mt-0 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow transition">
                View Profile
            </a>
        </div>

        <!-- Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-gray-700">Your Projects</h3>
                <p class="text-3xl font-bold text-indigo-600 mt-2">12</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-gray-700">Completed Tasks</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">48</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-gray-700">Pending Tasks</h3>
                <p class="text-3xl font-bold text-red-600 mt-2">7</p>
            </div>
        </div>

        <!-- Two Column Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4"> Recent Activity</h2>
                <ul class="space-y-3">
                    <li class="flex items-center justify-between">
                        <span class="text-gray-700">Task "UI Design" completed</span>
                        <span class="text-sm text-gray-500">2 hrs ago</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-gray-700">New project "E-Commerce App" started</span>
                        <span class="text-sm text-gray-500">1 day ago</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-gray-700">Commented on "API Integration"</span>
                        <span class="text-sm text-gray-500">3 days ago</span>
                    </li>
                </ul>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">⚡ Quick Actions</h2>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('user.dashboard') }}"
                       class="bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg py-3 text-center shadow transition">
                        My Projects
                    </a>
                    <a href="{{ route('user.dashboard') }}"
                       class="bg-green-500 hover:bg-green-600 text-white rounded-lg py-3 text-center shadow transition">
                        My Tasks
                    </a>
                    <a href="{{ route('user.dashboard') }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg py-3 text-center shadow transition">
                        Settings
                    </a>
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="bg-red-500 hover:bg-red-600 text-white rounded-lg py-3 text-center shadow transition">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

