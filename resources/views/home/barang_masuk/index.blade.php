@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">

                        <div class="card-header">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0">Table Barang Masuk</h3>
                                <!-- Pastikan nama route samakan dengan web.php -->
                                <a href="{{ route('barang_masuk.create') }}" class="btn btn-primary">Tambah Barang Masuk</a>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-0">
                           <table class="table table-bordered table-hover text-nowrap">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Nama Suplier</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        {{-- Pastikan $barang_masuk ini sama dengan yang dikirim dari Controller --}}
        @forelse ($barang_masuk as $bm)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $bm->nama_barang }}</td>
                <td>{{ $bm->nama_suplier }}</td>
                <td>{{ $bm->jumlah }}</td>
                <td>
                    <a href="{{ route('barang_masuk.edit', $bm->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('barang_masuk.destroy', $bm->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Data barang masuk belum tersedia.</td>
            </tr>
        @endforelse
    </tbody>
</table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
