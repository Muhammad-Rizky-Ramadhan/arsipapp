@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Pegawai</h3>

    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $pegawai->nama }}" required>
        </div>

        <div class="mb-3">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control" value="{{ $pegawai->nip }}">
        </div>

        <div class="mb-3">
            <label>Pangkat</label>
            <input type="text" name="pangkat" class="form-control" value="{{ $pegawai->pangkat }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Gaji Terakhir</label>
            <input type="date" name="tgl_gaji_terakhir" class="form-control"
                   value="{{ $pegawai->tgl_gaji_terakhir }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Gaji Berikutnya</label>
            <input type="date" name="tgl_gaji_berikutnya" class="form-control"
                   value="{{ $pegawai->tgl_gaji_berikutnya }}" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
