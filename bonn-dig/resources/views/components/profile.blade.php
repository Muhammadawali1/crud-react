@extends('layouts.app')

@section('title', 'Profile Gudang - Bonn DIG')

@section('content')
<div class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    <div class="hidden md:flex md:w-64 bg-white border-r border-gray-200">
        @include('components.sidebar')
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Navbar -->
        @include('components.navbar')

        <!-- Profile Content -->
        <main style="margin: 10px;">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 border-b pb-4">Profile Saya</h2>
            <!-- Profile Card -->
            <div
    class="bg-white shadow-lg rounded-xl p-6 flex flex-col md:flex-row items-center md:items-start gap-6 w-full max-w-full md:max-w-4xl mx-auto hover:shadow-xl transition-shadow">

    <!-- Avatar -->
    <div class="flex-shrink-0">
        <div
            class="h-24 w-24 md:h-28 md:w-28 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-3xl md:text-4xl font-bold text-white border-4 border-white">
            {{ strtoupper(substr(auth()->user()->name,0,1)) }}
        </div>
    </div>

    <!-- Info -->
    <div class="mt-4 md:mt-0 text-center md:text-left flex-1">
        <h3 class="text-xl md:text-2xl font-semibold text-gray-800">{{ auth()->user()->name }}</h3>
        <p class="text-gray-500 text-sm mb-3">
            <span class="font-medium">NIP:</span> {{ auth()->user()->nip ?? '-' }}
        </p>

        <div class="text-gray-700 space-y-2">
            <div class="flex justify-between border-t pt-2">
                <span class="font-medium text-gray-600">Role</span>
                <span class="text-gray-800">{{ auth()->user()->role }}</span>
            </div>
            <div class="flex justify-between border-t pt-2">
                <span class="font-medium text-gray-600">Divisi</span>
                <span class="text-gray-800">{{ auth()->user()->divisi ?? '-' }}</span>
            </div>
        </div>

        <div class="mt-4 md:mt-6 flex justify-center md:justify-start">
            <a href="#"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
               Edit Profile
            </a>
        </div>
    </div>
</div>
        </main>

        <!-- Footer -->
        @include('components.footer')
    </div>
</div>
@endsection