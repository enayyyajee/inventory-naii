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
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <h3>
                                Tabel Barang Keluar
                                <a class="btn btn-primary float-right"
                                    href="{{ route('barang_keluar.create') }}">
                                    Tambah Data Barang Keluar
                                </a>
                            </h3>
                        </div>

                        <div class="card-body table-responsive p-0">
                            <table class="table table-bordered table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th>Nama Barang</th>
                                        <th>Nama Customer</th>
                                        <th>Jumlah</th>
                                        <th style="width: 150px;">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($barang_keluar as $bk)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $bk->nama_barang }}</td>
                                            <td>{{ $bk->nama_customer }}</td>
                                            <td>{{ $bk->jumlah }}</td>
                                            <td>
                                                <!-- Tombol Edit -->
                                                <a class="btn btn-sm btn-warning"
                                                    href="{{ route('barang_keluar.edit', $bk->id) }}">
                                                    Edit
                                                </a>

                                                <!-- Form Hapus (Cara Aman Laravel) -->
                                                <form action="{{ route('barang_keluar.destroy', $bk->id) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Yakin mau hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Data Barang Keluar masih kosong.</td>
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
