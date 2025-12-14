@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-body">
            <h4 class="fw-bold mb-3">Tambah Pegawai</h4>
                <form action="/pegawai/simpan" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Pegawai</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Gaji Berikutnya</label>
                        <input type="date" name="tgl_gaji_berikutnya" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100">Simpan</button>
                </form>
        </div>
    </div>
</div>
@endsection
