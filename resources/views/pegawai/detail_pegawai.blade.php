@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="fw-bold mb-3">Detail Pegawai: {{ $pegawai->nama }}</h3>

    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('pegawai.data.tambah', $pegawai->id) }}" class="btn btn-success">
            + Tambah Data File
        </a>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- =============================
        DATA PRIBADI PEGAWAI
    ============================== --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Data Pribadi Pegawai</strong>
        </div>
        <div class="card-body">

            <div class="row mb-2">
                <div class="col-md-4 fw-semibold">Nama</div>
                <div class="col-md-8">{{ $pegawai->nama }}</div>
            </div>

            <div class="row mb-2">
                <div class="col-md-4 fw-semibold">NIP</div>
                <div class="col-md-8">{{ $pegawai->nip ?? '-' }}</div>
            </div>

            <div class="row mb-2">
                <div class="col-md-4 fw-semibold">Pangkat / Jabatan</div>
                <div class="col-md-8">{{ $pegawai->pangkat ?? '-' }}</div>
            </div>

            <div class="row mb-2">
                <div class="col-md-4 fw-semibold">Tanggal Naik Gaji Terakhir</div>
                <div class="col-md-8">
                    {{ $pegawai->tgl_gaji_terakhir
                        ? \Carbon\Carbon::parse($pegawai->tgl_gaji_terakhir)->format('d-m-Y')
                        : '-' }}
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 fw-semibold">Tanggal Naik Gaji Berikutnya</div>
                <div class="col-md-8">
                    {{ \Carbon\Carbon::parse($pegawai->tgl_gaji_berikutnya)->format('d-m-Y') }}
                </div>
            </div>

        </div>
    </div>

    {{-- =============================
        DATA KGB
    ============================== --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            <strong>Daftar KGB</strong>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:5%">#</th>
                        <th>Tanggal</th>
                        <th style="width:35%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($kgb as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                        <td class="d-flex gap-2">

                            {{-- tombol lihat --}}
                            @if($item->link_drive)
                                <a href="{{ $item->link_drive }}"
                                   target="_blank"
                                   class="btn btn-sm btn-primary">
                                    Lihat
                                </a>
                            @else
                                <span class="text-muted align-self-center">
                                    File sudah dihapus
                                </span>
                            @endif

                            {{-- tombol hapus --}}
                            @if($item->file_id)
                                <form action="{{ route('kgb.file.delete', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus file ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-3 text-muted">
                            Belum ada data KGB
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =============================
        DATA SK PANGKAT
    ============================== --}}
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <strong>Daftar SK Pangkat</strong>
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:5%">#</th>
                        <th>Tanggal</th>
                        <th style="width:35%">Link Drive</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($sk as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                        <td class="d-flex gap-2">
                            {{-- tombol lihat --}}
                            @if($item->link_drive)
                                <a href="{{ $item->link_drive }}"
                                target="_blank"
                                class="btn btn-sm btn-primary">
                                    Lihat
                                </a>
                            @else
                                <span class="text-muted align-self-center">
                                    File sudah dihapus
                                </span>
                            @endif

                            {{-- tombol hapus --}}
                            @if($item->file_id)
                                <form action="{{ route('sk.file.delete', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin hapus file SK Pangkat ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-3 text-muted">
                            Belum ada data SK Pangkat
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
