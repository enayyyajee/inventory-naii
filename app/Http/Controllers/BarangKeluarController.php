<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangKeluar; // 

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barang_keluar = BarangKeluar::all();
        return view('home.barang_keluar.index', compact('barang_keluar'));
    }

    public function create()
    {
        return view('home.barang_keluar.create');
    }

    public function store(Request $request)
    {
      $request->validate([
            'nama_barang' => 'required',
            'nama_customer'    => 'required',
            'jumlah'      => 'required',
        ]);

        BarangKeluar::create([
            'nama_barang' => $request->nama_barang,
            'nama_customer'    => $request->nama_customer,
            'jumlah'      => $request->jumlah,
        ]);

        return redirect()->route('barang_keluar.index')->with('success', 'Data berhasil disimpan!');
    }

    public function edit(string $id)
    {
        $barang_keluar = BarangKeluar::findOrFail($id);
        return view('Home.barang_keluar.edit', compact('barang_keluar'));
    }

    public function update(Request $request, string $id)
    {
        $barang_keluar = BarangKeluar::findOrFail($id);

         $barang_keluar->update([
        'nama_barang' => $request->nama_barang,
        'nama_customer'       => $request->nama_customer,
        'jumlah'      => $request->jumlah,
    ]);
        

        return redirect()->route('barang_keluar.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $barang_keluar = BarangKeluar::findOrFail($id);
        $barang_keluar->delete();

        return redirect()->route('barang_keluar.index')->with('success', 'Data berhasil dihapus!');
    }
}
