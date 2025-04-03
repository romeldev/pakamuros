<?php

namespace Modules\SIS\Services;

use Illuminate\Support\Facades\Http;
use Modules\SIS\Contracts\PackageApiServiceInterface;
use Illuminate\Support\Facades\File;

class PackageApiService implements PackageApiServiceInterface
{
    protected AuthService $auth;

    public function __construct(AuthService $auth)
    {
        $this->auth = $auth;
    }

	public function send(string $path): array
    {
        $token = $this->auth->authenticate();

        if(!File::exists($path)) throw new \Exception("File {$path} not found");

        $filename = File::name($path).'.'.File::extension($path);
        $contents = File::get($path);

        $response = Http::withToken($token)
            ->attach('archivoZip', $contents, $filename)
            ->post("https://desarrollo7.sis.gob.pe/setisis/paquetecarga/v1/");

        return $response->json();
    }

    public function check(string $packageId): array
    {
        $token = $this->auth->authenticate();

        $response = Http::withToken($token)
            ->get("https://desarrollo7.sis.gob.pe/setisis/paqueteconsulta/v1/{$packageId}");

        return $response->json();
    }

}
