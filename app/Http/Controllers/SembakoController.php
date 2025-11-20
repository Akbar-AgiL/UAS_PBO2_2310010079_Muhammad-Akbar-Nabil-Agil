<?php

namespace App\Http\Controllers;

use App\Models\Sembako;
use Illuminate\Http\Request;

class SembakoController extends Controller
{
    
    /**
     * Tampilkan semua data sembako.
     */
    public function index()
    {
        $data = Sembako::all();
        return view('sembako.index', compact('data'));
    }

    /**
     * Form tambah sembako.
     */
    public function create()
    {
        return view('sembako.create');
    }

    /**
     * Proses simpan data sembako.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'satuan' => 'required',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
        ]);

        Sembako::create($request->all());

        return redirect()->route('sembako.index')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Form edit sembako.
     */
    public function edit($id)
    {
        $sembako = Sembako::findOrFail($id);
        return view('sembako.edit', compact('sembako'));
    }

    /**
     * Proses update data sembako.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'satuan' => 'required',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
        ]);

        $item = Sembako::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('sembako.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Hapus data sembako.
     */
    public function destroy($id)
    {
        $item = Sembako::findOrFail($id);
        $item->delete();

        return redirect()->route('sembako.index')->with('success', 'Data berhasil dihapus');
    }
}
