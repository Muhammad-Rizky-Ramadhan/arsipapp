@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Daftar Pegawai</h3>
        <a href="/pegawai/tambah" class="btn btn-primary">+ Tambah Pegawai</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Nama Pegawai</th>
                        <th>Folder ID</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pegawai as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->folder_id }}</td>
                        <td>
                            <a href="/pegawai/{{ $p->id }}" class="btn btn-sm btn-info">Detail</a>
                        </td>
                    </tr>
                    @endforeach

                    @if($pegawai->count() == 0)
                    <tr>
                        <td colspan="4" class="text-center py-3">Belum ada data pegawai</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
