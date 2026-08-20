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
                                <div class="alert alert-info">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <h3>
                                Table Barang
                                <a class="btn btn-primary float-right" href="{{ route('barang.create') }}">
                                    Tambah Data Barang
                                </a>
                            </h3>
                        </div>

                        <div class="card-body table-responsive p-0">
                            <table class="table table-bordered table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Gambar</th>
                                        <th>Nama Barang</th>
                                        <th>ID Jenis</th>
                                        <th>Harga Beli</th>
                                        <th>Harga Jual</th>
                                        <th>Stok</th>
                                        <th style="width: 150px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($barang as $b)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                @if ($b->gambar)
                                                    <img src="{{ asset('assets/gambar/' . $b->gambar) }}"
                                                        width="70">
                                                @else
                                                    Tidak ada gambar
                                                @endif
                                            </td>

                                            <td>{{ $b->nama_barang }}</td>
                                            <td>{{ $b->id_jenis }}</td>
                                            <td>{{ $b->harga_beli }}</td>
                                            <td>{{ $b->harga_jual }}</td>
                                            <td>{{ $b->stok }}</td>

                                            <td>
                                                <a class="btn btn-sm btn-warning"
                                                    href="{{ route('barang.edit', $b->id) }}">
                                                    Edit
                                                </a>

                                                <a class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin mau hapus data ini ?')"
                                                    href="{{ route('barang.destroy', $b->id) }}">
                                                    Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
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
