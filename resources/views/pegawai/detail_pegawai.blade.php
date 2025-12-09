@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-3">Detail Pegawai: {{ $pegawai->nama }}</h3>

    <div class="mb-3">
        <a href="/pegawai/{{ $pegawai->id }}/tambah-data" class="btn btn-success">+ Tambah Data File</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Tanggal Kenaikan Gaji</th>
                        <th>Jenis Surat</th>
                        <th>Link Drive</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($files as $f)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $f->tanggal }}</td>
                        <td>{{ $f->jenis_surat }}</td>
                        <td><a href="{{ $f->link_drive }}" target="_blank" class="btn btn-sm btn-primary">Lihat</a></td>
                    </tr>
                    @endforeach

                    @if($files->count() == 0)
                    <tr>
                        <td colspan="4" class="text-center py-3">Belum ada file</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
