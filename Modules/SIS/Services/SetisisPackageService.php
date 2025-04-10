<?php

namespace Modules\SIS\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Modules\SIS\Contracts\ApiPackageServiceInterface;

class SetisisPackageService implements ApiPackageServiceInterface
{
    protected AuthService $auth;

    protected string $apiBaseUrl;

    public function __construct(AuthService $auth)
    {
        $this->auth = $auth;
        $this->apiBaseUrl = 'https://desarrollo7.sis.gob.pe/setisis';
    }

	public function send(string $path): array
    {
        $token = $this->auth->authenticate();

        if(!File::exists($path)) throw new \Exception("File {$path} not found");

        $filename = File::name($path).'.'.File::extension($path);
        $contents = File::get($path);

        $response = Http::withToken($token)
            ->attach('archivoZip', $contents, $filename)
            ->post("{$this->apiBaseUrl}/paquetecarga/v1/");

        return $response->json();
    }

    public function check(string $name): array
    {
        $token = $this->auth->authenticate();

        $response = Http::withToken($token)
            ->get("{$this->apiBaseUrl}/paqueteconsulta/v1/{$name}");

        return $response->json();
    }

}
