@extends('layouts.app')

@section('title', 'Detail Approval Bon Barang')

@section('content')
<div class="flex min-h-screen bg-gray-50">

    <!-- Sidebar (Desktop Only) -->
    <div class="hidden md:flex">
        @include('components.sidebar')
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- Navbar -->
        @include('components.navbar')

        <!-- Page Content -->
        <main class="flex-1 p-6">
            <div class="max-w-5xl mx-auto">
                <div class="flex items-center mb-6">
                    <a href="{{ route('atasan.bon.index') }}" class="text-gray-600 hover:text-gray-800 mr-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>
                    <h1 class="text-2xl font-bold">Detail Approval Bon Barang</h1>
                </div>

                <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Message -->
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

                <!-- Header Info -->
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Kode Bon</h3>
                            <p class="text-lg font-semibold">{{ $bonBarang->kode_bon }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">
                                @if($bonBarang->pegawai->role === 'atasan')
                                    Atasan
                                @else
                                    Pegawai
                                @endif
                            </h3>
                            <p class="text-lg">{{ $bonBarang->pegawai->name }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Tanggal Pengajuan</h3>
                            <p class="text-lg">{{ $bonBarang->tanggal_pengajuan->format('d/m/Y H:i') }}</p>
                        </div>
                        @if($bonBarang->keterangan)
                            <div class="md:col-span-3">
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Keterangan</h3>
                                <p class="text-lg">{{ $bonBarang->keterangan }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Approval Form -->
                @if($bonBarang->status === 'menunggu_atasan')
                    <!-- Add Item Form -->
                    <div class="bg-white shadow rounded-lg overflow-hidden mb-6">
                        <div class="px-6 py-4 bg-green-50 border-b">
                            <h2 class="text-lg font-semibold">Tambah Barang</h2>
                        </div>
                        <form action="{{ route('atasan.bon.add-item', $bonBarang->id) }}" method="POST" class="p-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Barang</label>
                                    <select name="barang_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                                        <option value="">Pilih Barang</option>
                                        @foreach($barangs as $barang)
                                            <option value="{{ $barang->id }}">{{ $barang->nama_barang }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                                    <input type="number" name="jumlah" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="0" required>
                                </div>
                                <div class="flex items-end">
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                        + Tambah Barang
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <form action="{{ route('atasan.bon.approve', $bonBarang->id) }}" method="POST" id="approvalForm">
                        @csrf
                        <div class="bg-white shadow rounded-lg overflow-hidden mb-6">
                            <div class="px-6 py-4 bg-blue-50 border-b">
                                <h2 class="text-lg font-semibold">Form Approval</h2>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="p-3 text-left">Barang</th>
                                            <th class="p-3 text-left">Jumlah Diminta</th>
                                            <th class="p-3 text-left">Jumlah Disetujui</th>
                                            <th class="p-3 text-left">Status</th>
                                            <th class="p-3 text-left">Catatan</th>
                                            <th class="p-3 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bonBarang->details as $detail)
                                            <tr class="border-t">
                                                <td class="p-3">
                                                    <strong>{{ $detail->barang->nama_barang }}</strong>
                                                    <br>
                                                    <span class="text-xs text-gray-500">{{ $detail->barang->satuan }}</span>
                                                </td>
                                                <td class="p-3">{{ $detail->jumlah_diminta }} {{ $detail->barang->satuan }}</td>
                                                <td class="p-3">
                                                    <input type="hidden" name="detail_id[]" value="{{ $detail->id }}">
                                                    <input type="number" 
                                                           name="jumlah_disetujui[]" 
                                                           value="{{ $detail->jumlah_diminta }}" 
                                                           min="1" 
                                                           class="w-20 px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                           onchange="updateStatus(this)">
                                                    {{ $detail->barang->satuan }}
                                                </td>
                                                <td class="p-3">
                                                    <select name="status_detail[]" class="px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="updateJumlah(this)">
                                                        <option value="disetujui" selected>Disetujui</option>
                                                        <option value="sebagian">Sebagian</option>
                                                        <option value="ditolak">Ditolak</option>
                                                    </select>
                                                </td>
                                                <td class="p-3">
                                                    <input type="text" 
                                                           name="catatan[]" 
                                                           class="w-full px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                           placeholder="Catatan...">
                                                </td>
                                                <td class="p-3 text-center">
                                                    <button type="button" onclick="confirmDelete({{ $detail->id }})" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 transition text-sm">
                                                        Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-between items-end gap-3 mt-6">
                            <!-- Tombol Tolak Bon -->
                            <button type="button" onclick="showRejectModal()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                Tolak Bon
                            </button>
                            
                            <!-- Tombol Setujui -->
                            <button type="submit" form="approvalForm" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                Setujui & Kirim ke Gudang
                            </button>
                        </div>
                    </form>
                @else
                    <!-- View Only Mode -->
                    <div class="bg-white shadow rounded-lg overflow-hidden mb-6">
                        <div class="px-6 py-4 bg-gray-50 border-b">
                            <h2 class="text-lg font-semibold">Detail Barang</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="p-3 text-left">Barang</th>
                                        <th class="p-3 text-left">Jumlah Diminta</th>
                                        <th class="p-3 text-left">Jumlah Disetujui</th>
                                        <th class="p-3 text-left">Status Detail</th>
                                        <th class="p-3 text-left">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bonBarang->details as $detail)
                                        <tr class="border-t">
                                            <td class="p-3">
                                                <strong>{{ $detail->barang->nama_barang }}</strong>
                                                <br>
                                                <span class="text-xs text-gray-500">{{ $detail->barang->satuan }}</span>
                                            </td>
                                            <td class="p-3">{{ $detail->jumlah_diminta }} {{ $detail->barang->satuan }}</td>
                                            <td class="p-3">
                                                @if($detail->jumlah_disetujui)
                                                    {{ $detail->jumlah_disetujui }} {{ $detail->barang->satuan }}
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="p-3">
                                                @switch($detail->status_detail)
                                                    @case('menunggu')
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                            Menunggu
                                                        </span>
                                                        @break
                                                    @case('disetujui')
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            Disetujui
                                                        </span>
                                                        @break
                                                    @case('ditolak')
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                            Ditolak
                                                        </span>
                                                        @break
                                                    @case('sebagian')
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                            Sebagian
                                                        </span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td class="p-3">
                                                @if($detail->catatan)
                                                    <span class="text-gray-600">{{ $detail->catatan }}</span>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Timeline -->
                @if($bonBarang->tanggal_atasan || $bonBarang->tanggal_gudang)
                    <div class="bg-white shadow rounded-lg p-6">
                        <h2 class="text-lg font-semibold mb-4">Riwayat Persetujuan</h2>
                        <div class="space-y-4">
                            @if($bonBarang->tanggal_atasan)
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 {{ $bonBarang->status === 'ditolak' ? 'bg-red-100' : 'bg-blue-100' }} rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 {{ $bonBarang->status === 'ditolak' ? 'text-red-600' : 'text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            @if($bonBarang->status === 'ditolak')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            @endif
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium">{{ $bonBarang->status === 'ditolak' ? 'Ditolak Atasan' : 'Disetujui Atasan' }}</p>
                                        <p class="text-sm text-gray-500">{{ $bonBarang->tanggal_atasan->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            @endif
                            
                            @if($bonBarang->tanggal_gudang)
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium">Disetujui Gudang</p>
                                        <p class="text-sm text-gray-500">{{ $bonBarang->tanggal_gudang->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </main>

        <!-- Footer -->
        @include('components.footer')

    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Alasan Penolakan</h3>
            <form id="rejectForm" method="POST" action="{{ route('atasan.bon.reject', $bonBarang->id) }}">
                @csrf
                <div class="mt-4">
                    <textarea name="alasan_penolakan" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan alasan penolakan..." required></textarea>
                </div>
                <div class="mt-4 flex justify-end gap-3">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Custom Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900">Konfirmasi Penolakan</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">Apakah Anda yakin ingin menolak bon ini?</p>
            </div>
            <div class="mt-4 flex justify-center gap-3">
                <button type="button" onclick="closeConfirmModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Batal
                </button>
                <button type="button" onclick="confirmReject()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    Ya, Tolak
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(select) {
    const row = select.closest('tr');
    const jumlahInput = row.querySelector('input[name="jumlah_disetujui[]"]');
    const statusSelect = row.querySelector('select[name="status_detail[]"]');
    const jumlahDiminta = parseInt(row.querySelector('td:nth-child(2)').textContent);
    const jumlahDisetujui = parseInt(jumlahInput.value);
    
    if (jumlahDisetujui === 0) {
        statusSelect.value = 'ditolak';
    } else if (jumlahDisetujui < jumlahDiminta) {
        statusSelect.value = 'sebagian';
    } else {
        statusSelect.value = 'disetujui';
    }
}

function updateJumlah(select) {
    const row = select.closest('tr');
    const jumlahInput = row.querySelector('input[name="jumlah_disetujui[]"]');
    const jumlahDiminta = parseInt(row.querySelector('td:nth-child(2)').textContent);
    
    if (select.value === 'ditolak') {
        jumlahInput.value = 0;
    } else if (select.value === 'sebagian') {
        // Keep current value or set to half if not set
        if (!jumlahInput.value || jumlahInput.value > jumlahDiminta) {
            jumlahInput.value = Math.floor(jumlahDiminta / 2);
        }
    } else {
        jumlahInput.value = jumlahDiminta;
    }
}

function confirmDelete(detailId) {
    if (confirm('Hapus barang ini dari bon?')) {
        // Create form dynamically
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("atasan.bon.remove-item", ":id") }}'.replace(':id', detailId);
        
        // Add CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        // Submit form
        document.body.appendChild(form);
        form.submit();
    }
}

function showRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.classList.remove('hidden');
}

function closeRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.classList.add('hidden');
    document.getElementById('rejectForm').reset();
}

function showConfirmModal(event) {
    event.preventDefault(); // Prevent form submission
    
    const alasan = document.querySelector('textarea[name="alasan_penolakan"]').value;
    
    if (!alasan.trim()) {
        alert('Alasan penolakan harus diisi!');
        return false;
    }
    
    const confirmModal = document.getElementById('confirmModal');
    confirmModal.classList.remove('hidden');
    
    return false;
}

function confirmReject() {
    // Close confirm modal
    closeConfirmModal();
    
    // Close reject modal
    closeRejectModal();
    
    // Submit the form
    document.getElementById('rejectForm').submit();
}
</script>
@endsection
