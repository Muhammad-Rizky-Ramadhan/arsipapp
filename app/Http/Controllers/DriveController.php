<?php

namespace App\Http\Controllers;

use App\Services\GoogleDriveService;

class DriveController extends Controller
{
    public function test()
    {
        $service = new GoogleDriveService();
        $drive = $service->drive();

        $folderMetadata = new \Google\Service\Drive\DriveFile([
            'name' => 'TestFolder',
            'mimeType' => 'application/vnd.google-apps.folder'
        ]);

        $folder = $drive->files->create($folderMetadata);

        return response()->json([
        'id' => $folder->id,
        'name' => $folder->name,
        'mimeType' => $folder->mimeType
    ]);
    }
}
