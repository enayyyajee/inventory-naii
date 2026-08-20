<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Supplier;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index()
{
    // Kode statistik yang sudah ada sebelumnya
    $total_barang = Barang::count();
    $total_barang_masuk = BarangMasuk::sum('jumlah');
    $total_barang_keluar = BarangKeluar::sum('jumlah');
    $total_supplier = Supplier::count();

    // AMBIL DATA HISTORY TERBARU (Tambahkan kode di bawah ini)
    // Pastikan relasi 'barang' dan 'supplier' sudah didefinisikan di Model jika ingin memanggil nama_barang/nama_supplier
    $history_masuk = BarangMasuk::with(['barang', 'supplier'])->latest()->take(5)->get();
    $history_keluar = BarangKeluar::with(['barang'])->latest()->take(5)->get();

    return view('home.dashboard', compact(
        'total_barang',
        'total_barang_masuk',
        'total_barang_keluar',
        'total_supplier',
        'history_masuk', // parsing ke view
        'history_keluar' // parsing ke view
    ));
}


}
