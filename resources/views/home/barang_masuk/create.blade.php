@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard v1</li>
                    </ol>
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
                            <h3 class="card-title">Tambah Data Barang Masuk</h3>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('barang_masuk.store') }}" method="POST">
                                @csrf

                                <!-- Nama Barang -->
                                <div class="mb-3">
                                    <label class="form-label">Nama Barang</label>
                                    <input type="text" class="form-control" name="nama_barang" value="{{ old('nama_barang') }}" />
                                </div>
                                @error('nama_barang')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror

                                <!-- Supplier -->
                                <div class="mb-3">
                                    <label class="form-label">Nama Supplier</label>
                                    <input type="text" class="form-control" name="nama_suplier" value="{{ old('nama_suplier') }}" />
                                </div>
                                @error('nama_suplier')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror

                                <!-- Jumlah -->
                                <div class="mb-3">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" class="form-control" name="jumlah" value="{{ old('jumlah') }}" />
                                </div>
                                @error('jumlah')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror

                                <button class="btn btn-primary" type="submit">Simpan</button>

                                <a class="btn btn-warning" href="{{ route('barang_masuk.index') }}">
                                    Kembali ke Halaman Barang Masuk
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
