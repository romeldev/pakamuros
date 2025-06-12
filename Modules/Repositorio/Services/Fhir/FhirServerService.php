<?php

namespace Modules\Repositorio\Services\Fhir;

use Illuminate\Support\Facades\Http;

class FhirServerService
{
    protected string $baseUrl;

    public function __construct()
    {
        $fhirServerUrl = param('REPOSITORIO.FHIR_SERVER_URL');

        if(trim($fhirServerUrl) === '') {
            throw new \Exception("Fhir Server URL is not set in the configuration.");
        }

        $this->baseUrl = $fhirServerUrl;
    }

    public function getBaseUrl() : string
    {
        return $this->baseUrl;
    }

    public function client() : \Illuminate\Http\Client\PendingRequest
    {
        return Http::baseUrl($this->baseUrl);
    }
}