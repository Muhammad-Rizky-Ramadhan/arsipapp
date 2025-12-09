<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FolderController extends Controller
{
    public function index()
    {
        // Ambil folder dari storage local (sementara)
        $folders = Storage::directories('arsip');

        return view('folder.index', compact('folders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required'
        ]);

        $namaFolder = $request->nama;

        // Buat folder baru
        Storage::makeDirectory('arsip/' . $namaFolder);

        return redirect()->route('folder.index')->with('success', 'Folder berhasil dibuat');
    }
}
