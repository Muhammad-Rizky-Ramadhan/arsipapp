<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;

class GoogleDriveService
{
    private function service()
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

    // ========================
    // create folder
    // ========================
    public function createFolder($name, $parentId = null)
    {
        $drive = $this->service();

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

    // ========================
    // upload file
    // ========================
    public function uploadFile($folderId, $file)
    {
        $drive = $this->service();

        $fileMetadata = new Drive\DriveFile([
            'name' => $file->getClientOriginalName(),
            'parents' => [$folderId]
        ]);

        return $drive->files->create($fileMetadata, [
            'data' => file_get_contents($file),
            'mimeType' => $file->getClientMimeType(),
            'uploadType' => 'multipart',
            'fields' => 'id, webViewLink'
        ]);
    }

    // ========================
    // delete folder + recursive
    // ========================
    public function deleteFolder($folderId)
    {
        $service = $this->service();

        try {
            // recursive delete
            $this->deleteRecursive($folderId, $service);

            // finally delete folder
            $service->files->delete($folderId);

            return true;
        } catch (\Exception $e) {
            \Log::error("Gagal menghapus folder: " . $e->getMessage());
            return false;
        }
    }

    private function deleteRecursive($folderId, $service)
    {
        $children = $service->files->listFiles([
            'q' => "'{$folderId}' in parents and trashed = false",
            'fields' => "files(id, mimeType)"
        ]);

        foreach ($children->files as $child) {
            // if child is folder → recurse
            if ($child->mimeType === 'application/vnd.google-apps.folder') {
                $this->deleteRecursive($child->id, $service);
            }

            // delete file or folder
            $service->files->delete($child->id);
        }
    }

    public function renameFolder($folderId, $newName)
    {
        $drive = $this->service();

        $fileMetadata = new Drive\DriveFile([
            'name' => $newName
        ]);

        $drive->files->update($folderId, $fileMetadata);
    }


    public function deleteFile($fileId)
    {
        $this->service()->files->delete($fileId);
    }


}
