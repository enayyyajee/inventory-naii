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
                            <h3 class="card-title">Tambah Data Suplier</h3>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('suplier.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="" class="form-label">Nama Suplier</label>
                                    <input type="text" class="form-control" name="nama_suplier" value="{{ old('nama_suplier') }}" />
                                </div>
                                @error('nama_supplier')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror

                                <div class="mb-3">
                                    <label for="" class="form-label">Alamat</label>
                                    <input type="text" class="form-control" name="alamat" value="{{ old('alamat') }}" />
                                </div>
                                @error('alamat')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror

                                 <div class="mb-3">
                                    <label for="" class="form-label">No Telp</label>
                                    <input type="text" class="form-control" name="no_telp" value="{{ old('no_telp') }}" />
                                </div>
                                @error('no_telp')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror

                                <button class="btn btn-primary" type="submit">Simpan</button>

                                <a class="btn btn-warning" href="{{ route('suplier.index') }}">
                                    Kembali ke Halaman Suplier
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
