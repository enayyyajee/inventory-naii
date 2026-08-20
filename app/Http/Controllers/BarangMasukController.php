<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasuk; // 👈 PASTIKAN BARIS INI ADA!

class BarangMasukController extends Controller
{
    public function index()
    {
        $barang_masuk = BarangMasuk::all();
        return view('home.barang_masuk.index', compact('barang_masuk'));
    }

    public function create()
    {
        return view('home.barang_masuk.create');
    }

    public function store(Request $request)
    {
      $request->validate([
            'nama_barang' => 'required',
            'nama_suplier'    => 'required',
            'jumlah'      => 'required',
        ]);

        BarangMasuk::create([
            'nama_barang' => $request->nama_barang,
            'nama_suplier'    => $request->nama_suplier,
            'jumlah'      => $request->jumlah,
        ]);

        return redirect()->route('barang_masuk.index')->with('success', 'Data berhasil disimpan!');
    }

    public function edit(string $id)
    {
        $barang_masuk = BarangMasuk::findOrFail($id);
        return view('Home.barang_masuk.edit', compact('barang_masuk'));
    }

    public function update(Request $request, string $id)
    {
        $barang_masuk = BarangMasuk::findOrFail($id);

         $barang_masuk->update([
        'nama_barang' => $request->nama_barang,
        'nama_suplier'       => $request->nama_suplier,
        'jumlah'      => $request->jumlah,
    ]);
        

        return redirect()->route('barang_masuk.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $barangMasuk->delete();

        return redirect()->route('barang_masuk.index')->with('success', 'Data berhasil dihapus!');
    }
}
