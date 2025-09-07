@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="min-h-screen bg-gray-100 p-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800"> Welcome back, {{ $user->name }}</h1>
            <a href="{{ route('admin.profile') }}"
               class="mt-4 sm:mt-0 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow transition">
                View Profile
            </a>
        </div>

        <!-- Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-gray-700">Total Users</h3>
                <p class="text-3xl font-bold text-indigo-600 mt-2">1,245</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-gray-700">Active Projects</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">87</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-gray-700">Pending Tasks</h3>
                <p class="text-3xl font-bold text-red-600 mt-2">14</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Recent Activities -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Recent Activities</h2>
                <ul class="space-y-3">
                    <li class="flex items-center justify-between">
                        <span class="text-gray-700">New user registered</span>
                        <span class="text-sm text-gray-500">2 mins ago</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-gray-700">Project "Dashboard Redesign" updated</span>
                        <span class="text-sm text-gray-500">30 mins ago</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-gray-700">Server backup completed</span>
                        <span class="text-sm text-gray-500">1 hr ago</span>
                    </li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">⚡ Quick Actions</h2>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('admin.dashboard') }}"
                       class="bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg py-3 text-center shadow transition">
                        Manage Users
                    </a>
                    <a href="{{ route('admin.dashboard') }}"
                       class="bg-green-500 hover:bg-green-600 text-white rounded-lg py-3 text-center shadow transition">
                        View Projects
                    </a>
                    <a href="{{ route('admin.dashboard') }}"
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
