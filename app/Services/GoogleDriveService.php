<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;

class GoogleDriveService
{
    public function drive()
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->addScope(Drive::DRIVE);
        $client->setAccessType('offline');

        $tokenPath = storage_path('app/google/token.json');

        if (file_exists($tokenPath)) {
            $accessToken = json_decode(file_get_contents($tokenPath), true);
            $client->setAccessToken($accessToken);

            if ($client->isAccessTokenExpired()) {
                $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
                file_put_contents($tokenPath, json_encode($client->getAccessToken()));
            }
        }

        return new Drive($client);
    }

    // ==============
    // BUAT FOLDER
    // ==============
    public function createFolder($name, $parentId = null)
    {
        $drive = $this->drive();

        $fileMetadata = new Drive\DriveFile([
            'name' => $name,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents' => $parentId ? [$parentId] : []
        ]);

        $folder = $drive->files->create($fileMetadata, [
            'fields' => 'id, name'
        ]);

        return $folder->id;
    }

    // ==============
    // UPLOAD FILE
    // ==============
    public function uploadFile($folderId, $file)
    {
        $drive = $this->drive();

        $fileMetadata = new Drive\DriveFile([
            'name' => $file->getClientOriginalName(),
            'parents' => [$folderId]
        ]);

        $uploaded = $drive->files->create($fileMetadata, [
            'data' => file_get_contents($file),
            'mimeType' => $file->getClientMimeType(),
            'uploadType' => 'multipart',
            'fields' => 'id, webViewLink'
        ]);

        return $uploaded;
    }
}
