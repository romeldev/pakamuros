<?php

namespace Modules\SIS\Services;

use Illuminate\Support\Facades\Http;
use Modules\SIS\Contracts\AuthServiceInterface;

class AuthService implements AuthServiceInterface
{
	public function authenticate(): ?string
	{
        $url = config('sis.setisis.url');

        $response = Http::post("{$url}/auth/v1/", [
            "usuario" => config('sis.setisis.username'),
            "clave" => config('sis.setisis.password')
        ]);

        if($response->status() == 200) {
            $body = $response->json();
            return $body['access_token'] ?? null;
        }

        return null;
	}
}
