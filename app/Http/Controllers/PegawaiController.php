<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\KGB;
use App\Models\SKPangkat;
use App\Services\GoogleDriveService;

class PegawaiController extends Controller
{
    // ========================
    // HALAMAN DAFTAR PEGAWAI
    // ========================
    public function index()
    {
        $pegawai = Pegawai::select('id', 'nama', 'tgl_gaji_berikutnya')->get();
        return view('pegawai.daftar_pegawai', compact('pegawai'));
    }

    // ========================
    // FORM TAMBAH PEGAWAI
    // ========================
    public function create()
    {
        return view('pegawai.tambah_pegawai');
    }

    // ========================
    // SIMPAN PEGAWAI + BUAT FOLDER DI DRIVE
    // ========================
    public function store(Request $r)
    {
        $r->validate([
            'nama' => 'required|string',
            'tgl_gaji_berikutnya' => 'required|date'
        ]);

        // Buat folder di Google Drive
        $drive = new GoogleDriveService();
        $folderId = $drive->createFolder($r->nama);

        Pegawai::create([
            'nama'                   => $r->nama,
            'folder_id'              => $folderId,
            'tgl_gaji_berikutnya'    => $r->tgl_gaji_berikutnya
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan!');
    }


    // ========================
    // HALAMAN DETAIL PEGAWAI
    // ========================
    public function detail($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        // Ambil data dari 2 tabel
        $kgb = KGB::where('pegawai_id', $id)->get();
        $sk  = SKPangkat::where('pegawai_id', $id)->get();

        return view('pegawai.detail_pegawai', compact('pegawai', 'kgb', 'sk'));
    }

    // ========================
    // FORM TAMBAH DATA SURAT
    // ========================
    public function createData($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai.tambah_data_pegawai', compact('pegawai'));
    }

    // ========================
    // SIMPAN DATA : KGB / SK PANGKAT
    // ========================
    public function storeData(Request $r, $id)
    {
        $r->validate([
            'jenis'   => 'required|in:kgb,sk_pangkat',
            'tanggal' => 'required|date',
            'file'    => 'required|file'
        ]);

        $pegawai = Pegawai::findOrFail($id);

        // Upload ke Google Drive
        $drive = new GoogleDriveService();
        $uploaded = $drive->uploadFile($pegawai->folder_id, $r->file('file'));

        
        $fileId = $uploaded->id ?? null;
        $link = $uploaded->webViewLink ?? null;

        // Simpan ke tabel sesuai pilihan user
        if ($r->jenis === 'kgb') {
            KGB::create([
                'pegawai_id' => $id,
                'tanggal'    => $r->tanggal,
                'file_id'    => $fileId,
                'link_drive' => $link
            ]);
        } else {
            SKPangkat::create([
                'pegawai_id' => $id,
                'tanggal'    => $r->tanggal,
                'file_id'    => $fileId,
                'link_drive' => $link
            ]);
        }

        return redirect("/pegawai/$id")->with('success', 'Data berhasil ditambahkan!');
    }

    // hapus pegawai
    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $drive = new GoogleDriveService();

        if ($pegawai->folder_id) {
            $drive->deleteFolder($pegawai->folder_id);
        }

        // Hapus pegawai dari DB
        $pegawai->delete();

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai dan seluruh berkas Drive berhasil dihapus!');
    }


    //edit pegawai
    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai.edit_pegawai', compact('pegawai'));
    }


    public function update(Request $r, $id)
    {
        $r->validate([
            'nama' => 'required|string',
            'nip' => 'nullable|string',
            'pangkat' => 'nullable|string',
            'tgl_gaji_terakhir' => 'nullable|date',
            'tgl_gaji_berikutnya' => 'required|date',
        ]);

        $pegawai = Pegawai::findOrFail($id);

        // Simpan nama lama untuk cek rename
        $namaLama = $pegawai->nama;

        // UPDATE DATABASE
        $pegawai->update([
            'nama' => $r->nama,
            'nip' => $r->nip,
            'pangkat' => $r->pangkat,
            'tgl_gaji_terakhir' => $r->tgl_gaji_terakhir,
            'tgl_gaji_berikutnya' => $r->tgl_gaji_berikutnya,
        ]);

        // RENAME FOLDER GOOGLE DRIVE JIKA NAMA BERUBAH
        if ($pegawai->folder_id && $namaLama !== $r->nama) {
            $drive = new GoogleDriveService();
            $drive->renameFolder($pegawai->folder_id, $r->nama);
        }

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui!');
    }

    // hapus file kgb yg gada di drive
    public function deleteAllKgb($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $kgbList = KGB::where('pegawai_id', $id)->get();
        $drive = new GoogleDriveService();

        foreach ($kgbList as $kgb) {
            if ($kgb->file_id) {
                try {
                    $drive->deleteFile($kgb->file_id);
                } catch (\Exception $e) {
                    // file sudah tidak ada → skip
                }
            }

            $kgb->delete(); // hapus record DB
        }

        return back()->with('success', 'Semua data KGB berhasil dihapus');
    }

}
