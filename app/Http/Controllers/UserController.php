<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::all();
        return view('home.user.index', compact("user"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("home.user.create");
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // 1. Jalankan Validasi terlebih dahulu
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
    ]);

    // 2. Simpan data ke database menggunakan Model User
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    // 3. Alihkan halaman kembali ke index
   return redirect()->route('user.index')->with('success', 'Data Berhasil ditambah');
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


    // 1. Cari data user berdasarkan ID yang diklik
    $user = User::find($id);

    // 2. Lempar data user tersebut ke halaman edit.blade.php
    return view('home.user.edit', compact('user'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    // 1. Validasi data input form edit
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $id, // Supaya email sendiri tidak dianggap duplikat
    ]);

    // 2. Cari data user yang mau di-update
    $user = User::find($id);

    // 3. Cek apakah user mengganti password atau tidak
    if ($request->filled('password')) {
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
    } else {
        // Jika password dikosongkan, update nama & email saja
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
    }

    // 4. Kembalikan ke halaman index dengan pesan sukses
    return redirect()->route('user.index')->with('success', 'Data Berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

    // 2. Eksekusi perintah hapus data
    $user->delete();

    // 3. Kembalikan ke halaman index dengan pesan sukses
    return redirect()->route('user.index')->with('success', 'Data Berhasil dihapus');
    }
}
