<?php

namespace Modules\SIS\Services;

use Illuminate\Support\Facades\Http;
use Modules\SIS\Contracts\AuthServiceInterface;

class AuthService implements AuthServiceInterface
{
	public function authenticate(): ?string
	{
        $response = Http::post("https://desarrollo7.sis.gob.pe/setisis/auth/v1/", [
            "usuario" => "00004210",
            "clave" => "clave#S1S"
        ]);

        if($response->status() == 200) {
            $body = $response->json();
            return $body['access_token'] ?? null;
        }

        return null;
	}
}
