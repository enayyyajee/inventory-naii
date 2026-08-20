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
                                Table Jenis

                                <a class="btn btn-primary float-right"
                                    href="{{ route('jenis.create') }}">
                                    Tambah Data Jenis
                                </a>
                            </h3>
                        </div>

                        <div class="card-body table-responsive p-0">
                            <table class="table table-bordered table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Jenis</th>
                                        <th style="width: 150px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($jenis as $j)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                           
                                            <td>{{ $j->nama_jenis }}</td>

                                            <td>
                                                <a class="btn btn-sm btn-warning"
                                                    href="{{ route('jenis.edit', $j->id) }}">
                                                    Edit
                                                </a>

                                                <a class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin mau hapus data ini ?')"
                                                    href="{{ route('jenis.destroy', $j->id) }}">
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
