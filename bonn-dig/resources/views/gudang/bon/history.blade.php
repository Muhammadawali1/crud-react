@extends('layouts.app')

@section('title', 'History Bon Barang')

@section('content')
<div class="flex min-h-screen bg-gray-50">

    <!-- Sidebar (Desktop Only) -->
    <div class="hidden md:flex">
        @include('components.sidebar')
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden main-content-with-sticky-sidebar main-content-with-sticky-navbar">

        <!-- Navbar -->
        @include('components.navbar')

        <!-- Page Content -->
        <main class="flex-1 p-6">
            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <h1 class="text-2xl font-bold mb-6">📋 History Bon Barang</h1>

            <!-- Kategori Filter -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="border-b">
                    <nav class="flex space-x-8 px-6" aria-label="Kategori Filter">
                        <button onclick="filterByCategory('all')" class="category-tab py-4 px-1 border-b-2 font-medium text-sm border-blue-500 text-blue-600" data-category="all">
                            📋 Lihat Semua Bon Barang
                        </button>
                        <button onclick="filterByCategory('divisi')" class="category-tab py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-category="divisi">
                            🏢 Lihat Bon Berdasarkan Semua Divisi
                        </button>
                        <button onclick="filterByCategory('bulan')" class="category-tab py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-category="bulan">
                            📅 Lihat Bon Berdasarkan Bulan
                        </button>
                    </nav>
                </div>
                
                <!-- Bulan Filter (Hidden by default) -->
                <div id="bulanFilter" class="hidden p-4 border-t">
                    <div class="flex items-center gap-4">
                        <label class="text-sm font-medium text-gray-700">Pilih Bulan:</label>
                        <select id="bulanSelect" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Bulan --</option>
                            @php
                                $months = [
                                    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                                    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                                    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                                ];
                                
                                // Get unique months from bon data
                                $bonMonths = $bonBarangs->flatten()->pluck('tanggal_pengajuan')->map(function($date) {
                                    return $date->format('m');
                                })->unique()->sort()->values();
                            @endphp
                            @foreach($bonMonths as $month)
                                <option value="{{ $month }}">{{ $months[$month] }} (Bon {{ $month }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Total Disetujui</p>
                            <p class="text-2xl font-semibold text-gray-900">
                                {{ $bonBarangs->flatten()->where('status', 'disetujui')->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-red-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Total Ditolak</p>
                            <p class="text-2xl font-semibold text-gray-900">
                                {{ $bonBarangs->flatten()->where('status', 'ditolak')->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Total Divisi</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $bonBarangs->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500">Total Bon</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $bonBarangs->flatten()->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History List -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                @if($bonBarangs->count() > 0)
                    @foreach($bonBarangs as $divisi => $bons)
                        <div class="mb-6">
                            <div class="px-6 py-4 bg-gray-50 border-b">
                                <h3 class="text-lg font-semibold text-gray-800">
                                    📍 Divisi: {{ $divisi ?: 'Tidak ada divisi' }}
                                    <span class="ml-2 text-sm text-gray-500">({{ $bons->count() }} bon)</span>
                                </h3>
                                <div class="mt-2 flex gap-4 text-sm">
                                    <span class="text-green-600">
                                        ✅ Disetujui: {{ $bons->where('status', 'disetujui')->count() }}
                                    </span>
                                    <span class="text-red-600">
                                        ❌ Ditolak: {{ $bons->where('status', 'ditolak')->count() }}
                                    </span>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="p-3 text-left">Kode Bon</th>
                                            <th class="p-3 text-left">Pemohon</th>
                                            <th class="p-3 text-left">Role</th>
                                            <th class="p-3 text-left">Tanggal</th>
                                            <th class="p-3 text-left">Jumlah Item</th>
                                            <th class="p-3 text-left">Status</th>
                                            <th class="p-3 text-left">Proses Selesai</th>
                                            <th class="p-3 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bons as $bon)
                                            <tr class="border-t hover:bg-gray-50 history-row" 
                                                data-divisi="{{ $bon->divisi }}" 
                                                data-bulan="{{ $bon->tanggal_pengajuan->format('m') }}"
                                                data-status="{{ $bon->status }}">
                                                <td class="p-3 font-mono text-sm">{{ $bon->kode_bon }}</td>
                                                <td class="p-3">
                                                    <span>{{ $bon->pegawai->name }}</span>
                                                </td>
                                                <td class="p-3">
                                                    @if($bon->pegawai->role === 'atasan')
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                            Atasan
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            Pegawai
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="p-3">{{ $bon->tanggal_pengajuan->format('d/m/Y') }}</td>
                                                <td class="p-3">{{ $bon->details->count() }} item</td>
                                                <td class="p-3">
                                                    @switch($bon->status)
                                                        @case('disetujui')
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                                ✅ Disetujui
                                                            </span>
                                                            @break
                                                        @case('ditolak')
                                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                                ❌ Ditolak
                                                            </span>
                                                            @break
                                                    @endswitch
                                                </td>
                                                <td class="p-3">
                                                    @if($bon->status === 'disetujui' && $bon->tanggal_gudang)
                                                        {{ $bon->tanggal_gudang->format('d/m/Y H:i') }}
                                                    @elseif($bon->status === 'ditolak' && $bon->tanggal_atasan)
                                                        {{ $bon->tanggal_atasan->format('d/m/Y H:i') }}
                                                    @else
                                                        <span class="text-gray-400">-</span>
                                                    @endif
                                                </td>
                                                <td class="p-3">
                                                    <div class="flex justify-center gap-2">
                                                        <a href="{{ route('gudang.bon.show', $bon->id) }}" 
                                                           class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 transition text-sm">
                                                            Detail
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="p-8 text-center text-gray-500">
                        <div class="mb-4">
                            <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-lg font-medium mb-2">Belum ada history bon barang</p>
                        <p class="text-sm">History akan muncul setelah ada bon yang disetujui atau ditolak</p>
                        <div class="mt-4">
                            <a href="{{ route('gudang.bon.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                Lihat Bon Menunggu
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>

<script>
function filterByCategory(category) {
    // Update tab styles
    document.querySelectorAll('.category-tab').forEach(tab => {
        if (tab.dataset.category === category) {
            tab.classList.remove('border-transparent', 'text-gray-500');
            tab.classList.add('border-blue-500', 'text-blue-600');
        } else {
            tab.classList.remove('border-blue-500', 'text-blue-600');
            tab.classList.add('border-transparent', 'text-gray-500');
        }
    });

    // Show/hide bulan filter
    const bulanFilter = document.getElementById('bulanFilter');
    if (category === 'bulan') {
        bulanFilter.classList.remove('hidden');
    } else {
        bulanFilter.classList.add('hidden');
    }

    // Filter table rows
    const rows = document.querySelectorAll('.history-row');
    rows.forEach(row => {
        let show = false;
        
        switch(category) {
            case 'all':
                show = true; // Show all bon from 001 to current
                break;
            case 'divisi':
                show = true; // Show all bon per divisi (default behavior)
                break;
            case 'bulan':
                const selectedBulan = document.getElementById('bulanSelect').value;
                show = selectedBulan === '' || row.dataset.bulan === selectedBulan;
                break;
        }
        
        row.style.display = show ? '' : 'none';
    });
}

// Handle bulan select change
document.addEventListener('DOMContentLoaded', function() {
    const bulanSelect = document.getElementById('bulanSelect');
    if (bulanSelect) {
        bulanSelect.addEventListener('change', function() {
            filterByCategory('bulan');
        });
    }
});
</script>
@endsection
