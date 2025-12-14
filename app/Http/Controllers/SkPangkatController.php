<?php

namespace App\Http\Controllers;

use App\Models\SKPangkat;
use App\Services\GoogleDriveService;

class SkPangkatController extends Controller
{
    public function deleteFile($id)
    {
        // ambil 1 data SK Pangkat
        $sk = SKPangkat::findOrFail($id);

        // hapus file di Google Drive (jika ada)
        if ($sk->file_id) {
            try {
                app(GoogleDriveService::class)
                    ->deleteFile($sk->file_id);
            } catch (\Exception $e) {
                \Log::warning('File Drive tidak ditemukan: ' . $sk->file_id);
            }
        }

        // 🔥 hapus record SK Pangkat
        $sk->delete();

        return back()->with('success', 'File SK Pangkat berhasil dihapus');
    }
}
