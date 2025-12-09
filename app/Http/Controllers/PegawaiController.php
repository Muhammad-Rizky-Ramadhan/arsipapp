<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\PegawaiData;
use App\Services\GoogleDriveService;

class PegawaiController extends Controller
{
    // ========================
    // HALAMAN UTAMA
    // ========================
    public function index()
    {
        $pegawai = Pegawai::all();
        return view('pegawai.home', compact('pegawai'));
    }

    // ========================
    // FORM TAMBAH PEGAWAI
    // ========================
    public function create()
    {
        return view('pegawai.tambah_pegawai');
    }

    // ========================
    // SIMPAN PEGAWAI BARU
    // + BUAT FOLDER DI GOOGLE DRIVE
    // ========================
    public function store(Request $r)
    {
        $r->validate([
            'nama' => 'required|string'
        ]);

        // Buat folder di Google Drive
        $drive = new GoogleDriveService();
        $folderId = $drive->createFolder($r->nama);

        // Simpan ke database
        Pegawai::create([
            'nama'      => $r->nama,
            'folder_id' => $folderId
        ]);

        return redirect('/')->with('success', 'Pegawai berhasil ditambahkan!');
    }

    // ========================
    // HALAMAN DETAIL PEGAWAI
    // ========================
    public function detail($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $files = PegawaiData::where('pegawai_id', $id)->get();

        return view('pegawai.detail_pegawai', compact('pegawai', 'files'));
    }

    // ========================
    // FORM TAMBAH DATA PEGAWAI
    // ========================
    public function createData($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai.tambah_data_pegawai', compact('pegawai'));
    }

    // ========================
    // SIMPAN DATA PEGAWAI
    // (UPLOAD FILE KE GOOGLE DRIVE)
    // ========================
    public function storeData(Request $r, $id)
    {
        $r->validate([
            'tanggal' => 'required|date',
            'jenis_surat' => 'required|string',
            'file' => 'required|file'
        ]);

        $pegawai = Pegawai::findOrFail($id);

        // Upload file ke Google Drive
        $drive = new GoogleDriveService();
        $uploaded = $drive->uploadFile($pegawai->folder_id, $r->file('file'));

        // Ambil link file
        $link = $uploaded->webViewLink ?? null;

        // Simpan data ke database
        PegawaiData::create([
            'pegawai_id' => $id,
            'tanggal' => $r->tanggal,
            'jenis_surat' => $r->jenis_surat,
            'link_drive' => $link
        ]);

        return redirect('/pegawai/'.$id)->with('success', 'Data berhasil ditambahkan!');
    }
}
