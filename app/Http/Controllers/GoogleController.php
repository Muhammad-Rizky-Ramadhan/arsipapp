<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;

class GoogleController extends Controller
{
    // STEP 1: Redirect ke halaman login Google
    public function redirect()
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->addScope([
            \Google\Service\Drive::DRIVE,
            \Google\Service\Drive::DRIVE_FILE
        ]);
        $client->setAccessType('offline');
        $client->setPrompt('consent select_account');

        $authUrl = $client->createAuthUrl();
        return redirect($authUrl);
    }

    // STEP 2: Callback (Google balik ke sini, lalu token disimpan)
    public function callback(Request $request)
    {
        if (!$request->has('code')) {
            return "Kode tidak ada dear";
        }

        $client = new Client();
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->addScope([
            \Google\Service\Drive::DRIVE,
            \Google\Service\Drive::DRIVE_FILE
        ]);

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        // simpan token di storage
        file_put_contents(
            storage_path('app/google/token.json'),
            json_encode($token)
        );

        return "Token Google Drive berhasil dibuat dear!";
    }
}
