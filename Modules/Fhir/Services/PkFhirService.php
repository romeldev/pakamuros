<?php

namespace Modules\Fhir\Services;

use Barryvdh\Reflection\DocBlock\Tag\SourceTag;
use Illuminate\Support\Facades\Http;

class PkFhirService {

    private $baseUrl;

    public function __construct()
    {
        $this->baseUrl = "http://localhost:99/api";
    }

    public function build(int $idAtencion)
    {
        $response = Http::get("{$this->baseUrl}/sync/attention/{$idAtencion}/build");

        if ($response->successful()) {
            return $response->json();
        }
        return null;
    }

    public function register(int $idAtencion)
    {
        $response = Http::post("{$this->baseUrl}/sync/attention/{$idAtencion}/register");

        if ($response->successful()) {
            return $response->json();
        }
        return null;
    }

    public function send(int $idAtencion)
    {
        $response = Http::post("{$this->baseUrl}/sync/attention/{$idAtencion}/send");
        if ($response->successful()) {
            return $response->json();
        }
        return null;
    }

    public function documents($documentNumber, $size = 3, $page = 1)
    {
        $response = Http::get("{$this->baseUrl}/repository/documents", [
            'documentNumber' => $documentNumber,
            'size' => $size,
            'page' => $page
        ]);

        if ($response->successful()) {
            return $response->json();
        }
        return null;
    }

    public function ips(string $idBundle)
    {
        $response = Http::get("{$this->baseUrl}/repository/ips/{$idBundle}");

        if ($response->successful()) {
            return $response->json();
        }
        return null;
    }

}
