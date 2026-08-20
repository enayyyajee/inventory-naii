@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Barang Keluar</h1>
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
                            <h3 class="card-title">Form Edit Barang Keluar</h3>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('barang_keluar.update', $barang_keluar->id) }}" method="POST">
                                @csrf
                                @method('PUT') {{-- 👈 Wajib ditambahkan untuk method update di Laravel --}}

                                <div class="mb-3">
        <label for="" class="form-label">Nama Barang</label>
        <input type="text" class="form-control" name="nama_barang" id="nama_barang" value="{{ $barang_keluar->nama_barang }}"/>
        @error('nama_barang')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

              <div class="mb-3">
        <label for="" class="form-label">Nama Customer</label>
        <input type="text" class="form-control" name="nama_customer" id="nama_customer" value="{{ $barang_keluar->nama_customer }}"/>
        @error('id_suplier')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

      <div class="mb-3">
        <label for="" class="form-label">Jumlah</label>
        <input type="number" class="form-control" name="jumlah" id="jumlah" value="{{ $barang_keluar->jumlah }}"/>
        @error('jumlah')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

                                <button class="btn btn-primary" type="submit">
                                    Update Data
                                </button>

                                <a class="btn btn-warning" href="{{ route('barang_keluar.index') }}">
                                    Kembali
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
