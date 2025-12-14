<?php

namespace App\Http\Controllers;

use App\Models\Kgb;
use App\Services\GoogleDriveService;

class KgbController extends Controller
{
    public function deleteFile($id)
    {
        // ambil 1 data KGB
        $kgb = Kgb::findOrFail($id);

        // hapus file di Google Drive (jika ada)
        if ($kgb->file_id) {
            try {
                app(GoogleDriveService::class)
                    ->deleteFile($kgb->file_id);
            } catch (\Exception $e) {
                // file sudah tidak ada di Drive → aman diabaikan
                \Log::warning('File Drive tidak ditemukan: ' . $kgb->file_id);
            }
        }

        // 🔥 HAPUS 1 RECORD KGB DARI DATABASE
        $kgb->delete();

        return back()->with('success', 'File & data KGB berhasil dihapus');
    }
}
