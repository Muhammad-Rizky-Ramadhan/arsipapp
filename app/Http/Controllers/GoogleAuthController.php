<?php

namespace App\Http\Controllers;

use Google\Client;
use Illuminate\Http\Request;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->addScope('https://www.googleapis.com/auth/drive');
        $client->setRedirectUri(url('/google/callback'));
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return redirect($client->createAuthUrl());
    }

    public function callback(Request $request)
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->setRedirectUri(url('/google/callback'));

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        file_put_contents(
            storage_path('app/google/token.json'),
            json_encode($token)
        );

        return "Berhasil dear ❤️ Token sudah disimpan.";
    }
}
