<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function pegawaiIndex(Request $request)
    {
        $search = $request->get('search');
        
        if ($search) {
            $barangs = Barang::where('nama_barang', 'like', '%' . $search . '%')
                            ->get();
        } else {
            $barangs = Barang::all();
        }
        
        return view('pegawai.barang.index', compact('barangs', 'search'));
    }

    public function atasanIndex(Request $request)
    {
        $search = $request->get('search');
        
        if ($search) {
            $barangs = Barang::where('nama_barang', 'like', '%' . $search . '%')
                            ->get();
        } else {
            $barangs = Barang::all();
        }
        
        return view('atasan.barang.index', compact('barangs', 'search'));
    }

    public function gudangIndex(Request $request)
    {
        $search = $request->get('search');
        
        if ($search) {
            $barangs = Barang::where('nama_barang', 'like', '%' . $search . '%')
                            ->get();
        } else {
            $barangs = Barang::all();
        }
        
        return view('gudang.barang.index', compact('barangs', 'search'));
    }

    public function create()
    {
        return view('gudang.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
        ]);

        Barang::create($request->all());

        return redirect()->route('gudang.barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('gudang.barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

        return redirect()->route('gudang.barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('gudang.barang.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
