@extends('layouts.app')

@section('title', 'Dashboard Gudang - Bonn DIG')

@section('content')
<div class="flex min-h-screen bg-gray-50">
    <!-- Sidebar (hidden di mobile) -->
    <div class="hidden md:flex">
        @include('components.sidebar')
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Navbar -->
        @include('components.navbar')

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

                <!-- Header Section -->
                <div class="mb-8">
                    <a href="{{ route('profile') }}" class="block group">
                        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-transparent hover:shadow-xl transition-all duration-300 hover:border-purple-600 hover:scale-[1.02]">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center group-hover:text-purple-600 transition-colors duration-300">
                                        <svg class="w-8 h-8 mr-3 text-purple-600 group-hover:text-purple-700 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                        Dashboard Gudang
                                    </h1>
                                    <p class="mt-2 text-gray-600 group-hover:text-purple-600 transition-colors duration-300">
                                        Selamat datang, <span class="font-semibold text-purple-600 group-hover:text-purple-700 transition-colors duration-300">{{ auth()->user()->name ?? 'Gudang' }}</span>
                                    </p>
                                    <p class="text-sm text-gray-500 mt-1 group-hover:text-gray-600 transition-colors duration-300">
                                        NIP: {{ auth()->user()->nip ?? '-' }} | Divisi: {{ auth()->user()->divisi ?? '-' }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500 group-hover:text-gray-600 transition-colors duration-300">{{ now()->timezone('Asia/Jakarta')->format('l, d F Y H:i') }} WIB</p>
                                    <div class="mt-2 h-5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <svg class="w-5 h-5 text-purple-600 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <a href="{{ route('gudang.barang.index') }}" class="group">
                        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 hover:border-purple-300 hover:scale-105">
                            <div class="flex items-center">
                                <div class="p-3 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-colors">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">Inventaris</p>
                                    <p class="text-lg font-semibold text-gray-900">Kelola Barang</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('gudang.barang.create') }}" class="group">
                        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 hover:border-green-300 hover:scale-105">
                            <div class="flex items-center">
                                <div class="p-3 bg-green-100 rounded-lg group-hover:bg-green-200 transition-colors">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">Barang</p>
                                    <p class="text-lg font-semibold text-gray-900">Tambah Barang</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('gudang.bon.index') }}" class="group">
                        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 hover:border-blue-300 hover:scale-105">
                            <div class="flex items-center">
                                <div class="p-3 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-colors">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">Pengajuan</p>
                                    <p class="text-lg font-semibold text-gray-900">Bon Barang</p>
                                </div>
                            </div>
                        </div>
                    </a>

                    <div class="group">
                        <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                            <div class="flex items-center">
                                <div class="p-3 bg-orange-100 rounded-lg">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">Status</p>
                                    <p class="text-lg font-semibold text-orange-600">Inventory</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Management Cards -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Bon Menunggu Approval -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="p-2 bg-yellow-100 rounded-lg">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-semibold text-gray-900">Bon Menunggu</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-400">
                                <div>
                                    <span class="text-sm font-medium">Laptop Dell 15"</span>
                                    <p class="text-xs text-gray-500">Dari: Ahmad Rizki</p>
                                </div>
                                <span class="text-xs text-yellow-600 font-semibold">1 jam lalu</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-400">
                                <div>
                                    <span class="text-sm font-medium">Monitor LG 24"</span>
                                    <p class="text-xs text-gray-500">Dari: Budi Santoso</p>
                                </div>
                                <span class="text-xs text-yellow-600 font-semibold">3 jam lalu</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-400">
                                <div>
                                    <span class="text-sm font-medium">Keyboard Mechanical</span>
                                    <p class="text-xs text-gray-500">Dari: Siti Nurhaliza</p>
                                </div>
                                <span class="text-xs text-yellow-600 font-semibold">5 jam lalu</span>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik Barang -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-semibold text-gray-900">Statistik Barang</h3>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Total Barang</span>
                                    <span class="font-semibold">1,234</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-purple-600 h-2 rounded-full" style="width: 100%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Stok Tersedia</span>
                                    <span class="font-semibold text-green-600">856</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: 69%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-600">Stok Rendah</span>
                                    <span class="font-semibold text-yellow-600">378</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-yellow-600 h-2 rounded-full" style="width: 31%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Aktivitas Terakhir -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-semibold text-gray-900">Aktivitas Terakhir</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Menambahkan Laptop ASUS</p>
                                    <p class="text-xs text-gray-500">2 jam lalu</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Mengupdate stok Mouse</p>
                                    <p class="text-xs text-gray-500">5 jam lalu</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Menolak pengajuan Smartphone</p>
                                    <p class="text-xs text-gray-500">1 hari lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Bon History -->
                    <div class="bg-white rounded-xl shadow-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Riwayat Bon</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <a href="{{ route('gudang.bon.history') }}" class="block p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors border border-purple-200">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-purple-800">Lihat Semua Riwayat</p>
                                        <p class="text-xs text-purple-600">Total: 156 transaksi</p>
                                    </div>
                                </div>
                            </a>
                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4 4v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4 4v1a3 3 0 003 3h10a3 3 0 003-3v-1"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">Export Data</p>
                                        <p class="text-xs text-gray-600">Download PDF/Excel</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Aksi Cepat</h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <a href="{{ route('gudang.barang.create') }}" class="block p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors border border-green-200">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-green-800">Input Barang Baru</p>
                                        <p class="text-xs text-green-600">Tambah ke inventaris</p>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('gudang.bon.index') }}" class="block p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors border border-blue-200">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-blue-800">Proses Bon</p>
                                        <p class="text-xs text-blue-600">Approval pengajuan</p>
                                    </div>
                                </div>
                            </a>
                            <div class="p-4 bg-orange-50 rounded-lg border border-orange-200">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-orange-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v1a3 3 0 003 3h0a3 3 0 003-3v-1m-6 0v1a3 3 0 003 3h0a3 3 0 003-3v-1m6-6V3a3 3 0 00-3-3H6a3 3 0 00-3 3v7m6 0v6"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-orange-800">Laporan Stok</p>
                                        <p class="text-xs text-orange-600">Generate report</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        <!-- Footer -->
        @include('components.footer')
    </div>
</div>
@endsection
