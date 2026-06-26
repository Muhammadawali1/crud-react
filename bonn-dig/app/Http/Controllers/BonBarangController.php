<?php

namespace App\Http\Controllers;

use App\Models\BonBarang;
use App\Models\BonBarangDetail;
use App\Models\Barang;
use App\Http\Controllers\NotifikasiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BonBarangController extends Controller
{
    // PEGAWAI METHODS
    public function pegawaiIndex()
    {
        $user = auth()->user();
        $userId = auth()->id();
        $status = request('status');
        
        \Log::info('Pegawai Index Debug - Auth Check', [
            'auth_id' => $userId,
            'user_object' => $user->toArray(),
            'user_id_from_object' => $user->id,
            'is_same' => $userId == $user->id,
            'status_filter' => $status
        ]);
        
        $query = BonBarang::where('pegawai_id', $user->id)
            ->with(['details.barang']);
            
        // Filter by status if provided
        if ($status && in_array($status, ['menunggu_atasan', 'disetujui', 'ditolak'])) {
            $query->where('status', $status);
        }
        
        $bonBarangs = $query->latest()->get();
        
        \Log::info('Pegawai Index Debug', [
            'user_id' => $userId,
            'user_role' => auth()->user()->role,
            'bon_count' => $bonBarangs->count(),
            'bon_ids' => $bonBarangs->pluck('id')->toArray(),
            'query_used' => 'pegawai_id = ' . $user->id . ($status ? ' AND status = ' . $status : '')
        ]);
        
        return view('pegawai.bon.index', compact('bonBarangs', 'status'));
    }

    public function create(Request $request)
    {
        $barangs = Barang::all();
        $selectedBarang = null;
        
        // Jika ada parameter barang, ambil data barang tersebut
        if ($request->get('barang')) {
            $selectedBarang = Barang::find($request->get('barang'));
        }
        
        return view('pegawai.bon.create', compact('barangs', 'selectedBarang'));
    }

    public function store(Request $request)
    {
        try {
            \Log::info('Pegawai Store Debug - Start', [
                'user_id' => auth()->id(),
                'request_data' => $request->all()
            ]);

            $request->validate([
                'barang_id' => 'required|array',
                'barang_id.*' => 'exists:barangs,id',
                'jumlah' => 'required|array',
                'jumlah.*' => 'required|integer|min:1',
                'keterangan' => 'nullable|string|max:255',
            ]);

            $user = auth()->user();
            
            \Log::info('Pegawai Store Debug - After Validation', [
                'user' => $user->toArray(),
                'pegawai_id' => $user->id,
                'divisi' => $user->divisi
            ]);
            
            DB::beginTransaction();
            
            $bonBarang = BonBarang::create([
                'pegawai_id' => $user->id,
                'divisi' => $user->divisi,
                'status' => 'menunggu_atasan',
                'keterangan' => $request->keterangan,
                'tanggal_pengajuan' => now(),
            ]);

            \Log::info('Pegawai Store Debug - Bon Created', [
                'bon_id' => $bonBarang->id,
                'bon_data' => $bonBarang->toArray()
            ]);

            foreach ($request->barang_id as $key => $barangId) {
                BonBarangDetail::create([
                    'bon_barang_id' => $bonBarang->id,
                    'barang_id' => $barangId,
                    'jumlah_diminta' => $request->jumlah[$key],
                    'status_detail' => 'menunggu',
                ]);
            }

            DB::commit();

            // Kirim notifikasi ke atasan
            NotifikasiController::notifyAtasanBonMasuk($bonBarang);

            \Log::info('Pegawai Store Debug - Success', [
                'bon_id' => $bonBarang->id,
                'details_count' => $bonBarang->details()->count()
            ]);

            return redirect()->route('pegawai.bon.index')
                ->with('success', 'Bon barang berhasil diajukan!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Pegawai Store Debug - Error', [
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
                'request_data' => $request->all()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function pegawaiShow($id)
    {
        $bonBarang = BonBarang::with(['details.barang', 'pegawai'])
            ->where('pegawai_id', auth()->id())
            ->findOrFail($id);
        
        return view('pegawai.bon.show', compact('bonBarang'));
    }

    // ATASAN METHODS
    public function atasanIndex()
    {
        $userDivisi = auth()->user()->divisi;
        
        $bonBarangs = BonBarang::with(['details.barang', 'pegawai'])
            ->where('divisi', $userDivisi)
            ->whereIn('status', ['menunggu_atasan', 'menunggu_gudang', 'disetujui', 'ditolak'])
            ->latest()
            ->get();
        
        return view('atasan.bon.index', compact('bonBarangs'));
    }

    public function atasanShow($id)
    {
        $bonBarang = BonBarang::with(['details.barang', 'pegawai'])
            ->findOrFail($id);
        
        $barangs = \App\Models\Barang::all();
        
        return view('atasan.bon.show', compact('bonBarang', 'barangs'));
    }

    public function atasanApprove(Request $request, $id)
    {
        $request->validate([
            'detail_id' => 'required|array',
            'detail_id.*' => 'exists:bon_barang_details,id',
            'jumlah_disetujui' => 'required|array',
            'jumlah_disetujui.*' => 'required|integer|min:0',
            'status_detail' => 'required|array',
            'status_detail.*' => 'in:disetujui,ditolak,sebagian',
            'catatan' => 'nullable|array',
            'catatan.*' => 'nullable|string|max:255',
        ]);

        $bonBarang = BonBarang::findOrFail($id);
        
        foreach ($request->detail_id as $key => $detailId) {
            $detail = BonBarangDetail::findOrFail($detailId);
            $detail->update([
                'jumlah_disetujui' => $request->jumlah_disetujui[$key],
                'status_detail' => $request->status_detail[$key],
                'catatan' => $request->catatan[$key] ?? null,
            ]);
        }

        $bonBarang->update([
            'status' => 'menunggu_gudang',
            'tanggal_atasan' => now(),
        ]);

        // Kirim notifikasi ke pegawai dan gudang
        NotifikasiController::notifyPegawaiBonDisetujuiAtasan($bonBarang);
        NotifikasiController::notifyGudangBonDisetujuiAtasan($bonBarang);

        return redirect()->route('atasan.bon.index')
            ->with('success', 'Bon barang berhasil diproses!');
    }

    public function atasanReject(Request $request, $id)
    {
        \Log::info('Atasan Reject Debug - Start', [
            'request_data' => $request->all(),
            'bon_id' => $id,
            'user_id' => auth()->id()
        ]);

        $request->validate([
            'alasan_penolakan' => 'required|string|max:255',
        ]);

        \Log::info('Atasan Reject Debug - After Validation', [
            'alasan_penolakan' => $request->alasan_penolakan
        ]);

        $bonBarang = BonBarang::where('status', 'menunggu_atasan')->findOrFail($id);
        
        \Log::info('Atasan Reject Debug - Bon Found', [
            'bon_id' => $bonBarang->id,
            'current_status' => $bonBarang->status
        ]);
        
        $bonBarang->details()->update([
            'status_detail' => 'ditolak',
            'catatan' => $request->alasan_penolakan,
        ]);

        $bonBarang->update([
            'status' => 'ditolak',
            'tanggal_atasan' => now(),
        ]);

        // Kirim notifikasi ke pegawai
        NotifikasiController::notifyPegawaiBonDitolakAtasan($bonBarang, $request->alasan_penolakan);

        \Log::info('Atasan Reject Debug - Success', [
            'bon_id' => $bonBarang->id,
            'new_status' => $bonBarang->status
        ]);

        return redirect()->route('atasan.bon.index')
            ->with('success', 'Bon barang ditolak!');
    }

    // ATASAN BON SENDIRI
    public function atasanMyBonIndex()
    {
        $bonBarangs = BonBarang::with(['details.barang'])
            ->where('pegawai_id', auth()->id())
            ->latest()
            ->get();
        
        return view('atasan.bon.my-index', compact('bonBarangs'));
    }

    public function atasanMyBonCreate(Request $request)
    {
        $barangs = Barang::all();
        $selectedBarang = null;
        
        // Jika ada parameter barang, ambil data barang tersebut
        if ($request->get('barang')) {
            $selectedBarang = Barang::find($request->get('barang'));
        }
        
        return view('atasan.bon.my-create', compact('barangs', 'selectedBarang'));
    }

    public function atasanMyBonStore(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|array',
            'barang_id.*' => 'exists:barangs,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $user = auth()->user();
        
        $bonBarang = BonBarang::create([
            'pegawai_id' => $user->id,
            'divisi' => $user->divisi,
            'status' => 'menunggu_gudang', // Langsung ke gudang
            'keterangan' => $request->keterangan,
            'tanggal_pengajuan' => now(),
            'tanggal_atasan' => now(), // Auto approve oleh atasan sendiri
        ]);

        foreach ($request->barang_id as $key => $barangId) {
            BonBarangDetail::create([
                'bon_barang_id' => $bonBarang->id,
                'barang_id' => $barangId,
                'jumlah_diminta' => $request->jumlah[$key],
                'jumlah_disetujui' => $request->jumlah[$key], // Auto approve
                'status_detail' => 'disetujui',
            ]);
        }

        // Kirim notifikasi ke gudang
        NotifikasiController::notifyGudangBonDisetujuiAtasan($bonBarang);

        return redirect()->route('atasan.bon.my')
            ->with('success', 'Bon barang berhasil diajukan dan langsung disetujui!');
    }

    public function atasanMyBonShow($id)
    {
        $bonBarang = BonBarang::with(['details.barang'])
            ->where('pegawai_id', auth()->id())
            ->findOrFail($id);
        
        return view('atasan.bon.my-show', compact('bonBarang'));
    }

    // GUDANG METHODS
    public function gudangIndex()
    {
        $bonBarangs = BonBarang::with(['details.barang', 'pegawai'])
            ->where('status', 'menunggu_gudang')
            ->latest()
            ->get();
        
        return view('gudang.bon.index', compact('bonBarangs'));
    }

    public function gudangHistory()
    {
        $bonBarangs = BonBarang::with(['details.barang', 'pegawai'])
            ->whereIn('status', ['disetujui', 'ditolak'])
            ->latest()
            ->get()
            ->groupBy('divisi');
        
        return view('gudang.bon.history', compact('bonBarangs'));
    }

    public function atasanAddItem(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $bonBarang = BonBarang::where('status', 'menunggu_atasan')->findOrFail($id);
        
        // Cek apakah barang sudah ada di bon
        $existingDetail = $bonBarang->details()
            ->where('barang_id', $request->barang_id)
            ->first();
            
        if ($existingDetail) {
            // Update jumlah jika barang sudah ada
            $existingDetail->jumlah_diminta += $request->jumlah;
            $existingDetail->save();
        } else {
            // Tambah barang baru
            BonBarangDetail::create([
                'bon_barang_id' => $bonBarang->id,
                'barang_id' => $request->barang_id,
                'jumlah_diminta' => $request->jumlah,
                'status_detail' => 'menunggu',
            ]);
        }

        return redirect()->route('atasan.bon.show', $id)
            ->with('success', 'Barang berhasil ditambahkan ke bon!');
    }

    public function atasanRemoveItem($detailId)
    {
        $detail = BonBarangDetail::findOrFail($detailId);
        $bonId = $detail->bon_barang_id;
        
        // Hanya boleh hapus jika status bon masih menunggu_atasan
        if ($detail->bonBarang->status !== 'menunggu_atasan') {
            return redirect()->route('atasan.bon.show', $bonId)
                ->with('error', 'Tidak bisa menghapus barang, bon sudah diproses!');
        }
        
        $detail->delete();
        
        return redirect()->route('atasan.bon.show', $bonId)
            ->with('success', 'Barang berhasil dihapus dari bon!');
    }

    public function gudangShow($id)
    {
        $bonBarang = BonBarang::with(['details.barang', 'pegawai'])
            ->where('status', 'menunggu_gudang')
            ->findOrFail($id);
        
        return view('gudang.bon.show', compact('bonBarang'));
    }

    public function gudangApprove(Request $request, $id)
    {
        $request->validate([
            'detail_id' => 'required|array',
            'detail_id.*' => 'exists:bon_barang_details,id',
            'jumlah_disetujui' => 'required|array',
            'jumlah_disetujui.*' => 'required|integer|min:0',
            'status_detail' => 'required|array',
            'status_detail.*' => 'in:disetujui,ditolak,sebagian',
            'catatan' => 'nullable|array',
            'catatan.*' => 'nullable|string|max:255',
        ]);

        $bonBarang = BonBarang::findOrFail($id);
        
        foreach ($request->detail_id as $key => $detailId) {
            $detail = BonBarangDetail::findOrFail($detailId);
            
            // Update stok barang hanya jika disetujui
            if ($request->status_detail[$key] === 'disetujui' || $request->status_detail[$key] === 'sebagian') {
                $barang = $detail->barang;
                $jumlahKeluar = $request->jumlah_disetujui[$key];
                
                if ($barang->stok >= $jumlahKeluar) {
                    $barang->decrement('stok', $jumlahKeluar);
                } else {
                    return redirect()->back()
                        ->with('error', 'Stok tidak mencukupi untuk barang: ' . $barang->nama_barang);
                }
            }
            
            $detail->update([
                'jumlah_disetujui' => $request->jumlah_disetujui[$key],
                'status_detail' => $request->status_detail[$key],
                'catatan' => $request->catatan[$key] ?? null,
            ]);
        }

        $bonBarang->update([
            'status' => 'disetujui',
            'tanggal_gudang' => now(),
        ]);

        // Kirim notifikasi ke pegawai dan atasan
        NotifikasiController::notifyPegawaiBonDisetujuiGudang($bonBarang);
        NotifikasiController::notifyAtasanBonDisetujuiGudang($bonBarang);

        return redirect()->route('gudang.bon.index')
            ->with('success', 'Bon barang berhasil disetujui dan stok telah dikurangi!');
    }

    public function gudangReject(Request $request, $id)
    {
        \Log::info('Gudang Reject Debug - Start', [
            'request_data' => $request->all(),
            'bon_id' => $id,
            'user_id' => auth()->id()
        ]);

        $request->validate([
            'alasan_penolakan' => 'required|string|max:255',
        ]);

        \Log::info('Gudang Reject Debug - After Validation', [
            'alasan_penolakan' => $request->alasan_penolakan
        ]);

        $bonBarang = BonBarang::findOrFail($id);
        
        \Log::info('Gudang Reject Debug - Bon Found', [
            'bon_id' => $bonBarang->id,
            'current_status' => $bonBarang->status
        ]);
        
        $bonBarang->details()->update([
            'status_detail' => 'ditolak',
            'catatan' => $request->alasan_penolakan,
        ]);

        $bonBarang->update([
            'status' => 'ditolak',
            'tanggal_gudang' => now(),
        ]);

        // Kirim notifikasi ke pegawai dan atasan
        NotifikasiController::notifyPegawaiBonDitolakGudang($bonBarang, $request->alasan_penolakan);
        NotifikasiController::notifyAtasanBonDitolakGudang($bonBarang, $request->alasan_penolakan);

        \Log::info('Gudang Reject Debug - Success', [
            'bon_id' => $bonBarang->id,
            'new_status' => $bonBarang->status
        ]);

        return redirect()->route('gudang.bon.index')
            ->with('success', 'Bon barang ditolak!');
    }
}
