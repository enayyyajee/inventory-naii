@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Barang Masuk</h1>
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
                            <h3 class="card-title">Form Edit Barang Masuk</h3>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('barang_masuk.update', $barang_masuk->id) }}" method="POST">
                                @csrf
                                @method('PUT') 
                        <div class="mb-3">
        <label for="" class="form-label">Nama Barang</label>
        <input type="text" class="form-control" name="nama_barang" id="nama_barang" value="{{ $barang_masuk->nama_barang }}"/>
        @error('nama_barang')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

              <div class="mb-3">
        <label for="" class="form-label">Nama Suplier</label>
        <input type="text" class="form-control" name="nama_suplier" id="nama_suplier" value="{{ $barang_masuk->nama_suplier }}"/>
        @error('nama_suplier')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

      <div class="mb-3">
        <label for="" class="form-label">Jumlah</label>
        <input type="number" class="form-control" name="jumlah" id="jumlah" value="{{ $barang_masuk->jumlah }}"/>
        @error('jumlah')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>
                               

                                <button class="btn btn-primary" type="submit">
                                    Update Data
                                </button>

                                <a class="btn btn-warning" href="{{ route('barang_masuk.index') }}">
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
