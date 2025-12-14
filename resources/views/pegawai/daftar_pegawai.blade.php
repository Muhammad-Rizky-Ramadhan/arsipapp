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
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Pegawai</th>
                        <th>Tanggal Naik Gaji Berikutnya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pegawai as $p)
                    <tr>
                        <td>{{ $p->nama }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tgl_gaji_berikutnya)->format('d-m-Y') }}</td>
                        <td>
                            <a href="{{ url('/pegawai/'.$p->id) }}" class="btn btn-primary btn-sm">
                                Detail
                            </a>
                            <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ url('/pegawai/'.$p->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
