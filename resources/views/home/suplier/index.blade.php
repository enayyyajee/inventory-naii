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
                                Tabel Supplier
                                <a class="btn btn-primary float-right"
                                    href="{{ route('suplier.create') }}">
                                    Tambah Data Supplier
                                </a>
                            </h3>
                        </div>

                        <div class="card-body table-responsive p-0">
                            <table class="table table-bordered table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Nama Supplier</th>
                                        <th>Alamat</th>
                                        <th>No Telp</th>
                                      
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($supplier as $item)
                                        <tr>
                                            <!-- 1. Nomor urut -->
                                            <td>{{ $loop->iteration }}</td>

                                            <!-- 2. Nama Supplier -->
                                            <td>{{ $item->nama_supplier ?? $item->nama_suplier }}</td>

                                            <!-- 3. Alamat -->
                                            <td>{{ $item->alamat }}</td>

                                            <!-- 4. No Telp -->
                                            <td>{{ $item->no_telp ?? $item->no_hp }}</td>

                                            <!-- 5. Email -->


                                            <!-- 6. Tombol Action -->
                                            <td>
                                                <a href="{{ route('suplier.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                                <form action="{{ route('suplier.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Data Supplier belum tersedia.</td>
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
