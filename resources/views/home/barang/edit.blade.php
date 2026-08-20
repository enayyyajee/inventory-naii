@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Barang</h1>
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
                            <h3 class="card-title">Form Edit Barang</h3>
                        </div>

                        <div class="card-body">
                           <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        @if (isset($barang->gambar) && !empty($barang->gambar))
            <img src="{{ url('image/' . $barang->gambar) }}" alt="" class="rounded"
                style="width: 100px; max-width: 100px; height: auto;">
        @else
            <img src="{{ url('image/nophoto.jpg') }}" alt="" class="rounded"
                style="width: 100px; max-width: 100px; height: auto;">
        @endif
        <label for="" class="form-label">Gambar</label>
        <input type="file" class="form-control" name="gambar" id="gambar" aria-describedby="helpId" placeholder="" />
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Nama Barang</label>
        <input type="text" class="form-control" name="nama_barang" id="nama_barang" value="{{ $barang->nama_barang }}" />
        @error('nama_barang')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Id Jenis</label>
        <input type="number" class="form-control" name="id_jenis" id="id_jenis" value="{{$barang->id_jenis}}">
        @error('id_jenis')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Harga Jual</label>
        <input type="number" class="form-control" name="harga_jual" id="harga_jual" value="{{ $barang->harga_jual }}" />
        @error('harga_jual')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

        <div class="mb-3">
        <label for="" class="form-label">Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" id="harga_beli" value="{{ $barang->harga_beli }}" />
        @error('harga_beli')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Stok</label>
        <input type="number" class="form-control" name="stok" id="stok" value="{{ $barang->stok }}" />
        @error('stok')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary" type="submit">Update</button>
    <a class="btn btn-warning" href="{{ route('barang.index') }}">Kembali ke Barang</a>
</form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
