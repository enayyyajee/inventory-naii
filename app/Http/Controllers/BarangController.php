<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();

        return view('home.barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'nama_barang' => 'required',
            'id_jenis' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

         if (!empty($request->gambar)) {
        //maka proses berikut dijalankan
        $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
        //setelah gambarnya masuk, maka pindahkan gambar ke folder image di public
        $request->gambar->move(public_path('image'), $fileName);
    } else {
        $fileName = 'nophoto.jpg';
    }

        // Simpan data barang
        Barang::create([
    'gambar' => $fileName,
    'nama_barang' => $request->nama_barang,
    'id_jenis' => $request->id_jenis,
    'harga_beli' => $request->harga_beli,
    'harga_jual' => $request->harga_jual,
    'stok' => $request->stok,
        ]);

        // Kembali ke halaman barang
        return redirect()->route('barang.index')
            ->with('success', 'Data Barang Berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);

        return view('home.barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi data
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'nama_barang' => 'required',
            'id_jenis' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        // Cari data barang
        $barang = Barang::findOrFail($id);

        // cek jika ada file gambar baru yang diupload
    if (!empty($request->gambar)) {
        // hapus gambar lama kecuali default "nophoto.jpg"
        if ($barang->gambar && $barang->gambar != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->gambar))) {
            unlink(public_path('image/' . $barang->gambar));
        }

        // simpan gambar baru
        $fileName = 'gambar-' . uniqid() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('image'), $fileName);
    } else {
        // kalau tidak upload gambar baru, pakai gambar lama
        $fileName = $barang->gambar;
    }

        // Update data barang
        $barang->update([
             'gambar' => $fileName,
            'nama_barang' => $request->nama_barang,
            'id_jenis' => $request->id_jenis,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->stok,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Data Barang Berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

         // hapus gambar kalau bukan default "nophoto.jpg"
    if ($barang->gambar && $barang->gambar != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->gambar))) {
        unlink(public_path('image/' . $barang->gambar));
    }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data Barang Berhasil dihapus');
    }
}
