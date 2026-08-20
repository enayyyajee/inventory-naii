<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    public function index()
    {
        $jenis = Jenis::all();

        return view('home.jenis.index', compact('jenis'));
    }

    public function create()
    {
        return view('home.jenis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
        'nama_jenis' => 'required',
    ]);

    Jenis::create([
        'nama_jenis' => $request->nama_jenis, // Ganti 'nama' menjadi 'nama_jenis'
    ]);

    return redirect()->route('jenis.index')
        ->with('success', 'Data Jenis Berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jenis = Jenis::findOrFail($id);

        return view('home.jenis.edit', compact('jenis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jenis' => 'required',
        ]);

        $jenis = Jenis::findOrFail($id);

        $jenis->update([
            'nama_jenis' => $request->nama_jenis,
        ]);

        return redirect()->route('jenis.index')
            ->with('success', 'Data Jenis Berhasil diubah');
    }

    public function destroy($id)
    {
        $jenis = Jenis::findOrFail($id);

        $jenis->delete();

        return redirect()->route('jenis.index')
            ->with('success', 'Data Jenis Berhasil dihapus');
    }
}
