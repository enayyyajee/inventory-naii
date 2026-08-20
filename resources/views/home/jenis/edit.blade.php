@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Jenis</h1>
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
                            <h3 class="card-title">Form Edit Jenis</h3>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('jenis.update', $jenis->id) }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Nama Jenis</label>
                                    <input type="text" class="form-control" name="nama_jenis"
                                        value="{{ old('nama_jenis', $jenis->nama_jenis) }}" />
                                </div>

                                @error('nama_jenis')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror

                                <button class="btn btn-primary" type="submit">
                                    Update Data
                                </button>

                                <a class="btn btn-warning" href="{{ route('jenis.index') }}">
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
