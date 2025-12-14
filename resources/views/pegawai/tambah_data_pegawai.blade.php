@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-body">
            <h4 class="fw-bold mb-3">Tambah Data untuk {{ $pegawai->nama }}</h4>

            <form action="/pegawai/{{ $pegawai->id }}/simpan-data" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tanggal Naik Jabatan</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="mb-3">
                    <select name="jenis" class="form-control" required>
                        <option value="">-- Pilih Jenis Surat --</option>
                        <option value="kgb">KGB</option>
                        <option value="sk_pangkat">SK Pangkat</option>
                    </select>


                    <!-- <label class="form-label">Jenis Surat</label>
                    <input type="text" name="jenis_surat" class="form-control" placeholder="Contoh: Surat Kenaikan Jabatan" required> -->
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload File</label>
                    <input type="file" name="file" class="form-control" required>
                </div>

                <button class="btn btn-success w-100">Upload</button>
            </form>
        </div>
    </div>
</div>
@endsection
