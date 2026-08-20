<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SuplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $supplier = Supplier::all();
    return view('Home.suplier.index', compact('supplier'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('Home.suplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
   $request->validate([
            'nama_suplier' => 'required',
            'alamat'       => 'required',
            'no_telp'      => 'required',
        ]);

        // 2. Simpan Data
        Supplier::create([
            'nama_suplier' => $request->nama_suplier,
            'alamat'       => $request->alamat,
            'no_telp'      => $request->no_telp,
        ]);

        return redirect()->route('suplier.index')->with('success', 'Data supplier berhasil ditambahkan!');

    return redirect()->route('suplier.index');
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
        $supplier = Supplier::findOrFail($id);


    return view('Home.suplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);


    $supplier->update([
        'nama_suplier' => $request->nama_suplier,
        'alamat'       => $request->alamat,
        'no_telp'      => $request->no_telp,
    ]);

    return redirect()->route('suplier.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);

    // 2. Hapus datanya dari database
    $supplier->delete();

    // 3. Kembalikan ke halaman index supplier dengan pesan sukses
    return redirect()->route('suplier.index')->with('success', 'Data supplier berhasil dihapus!');
    }
}
