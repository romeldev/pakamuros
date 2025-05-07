<?php

namespace Modules\SIS\Services;

use Illuminate\Support\Facades\Http;
use Modules\SIS\Contracts\AuthServiceInterface;
use Illuminate\Support\Facades\Cache;

class AuthService implements AuthServiceInterface
{
	public function authenticate(): ?string
	{
        $accessToken = Cache::get('setisis_access_token');

        if(!$accessToken) {
            $token = $this->fetchToken();

            $accessToken = $token['access_token'] ?? null;
            $expiresIn = $token['expires_in'] ?? null;

            if($accessToken && $expiresIn) {
                Cache::put('setisis_access_token', $accessToken, $expiresIn - 100);
            }
        }

        return $accessToken;
	}

    public function fetchToken(): ? array
    {
        $url = config('sis.setisis.url');

        $response = Http::post("{$url}/auth/v1/", [
            "usuario" => config('sis.setisis.username'),
            "clave" => config('sis.setisis.password')
        ]);

        if($response->status() == 200) {
            return $response->json();
        }

        return null;
    }
}
