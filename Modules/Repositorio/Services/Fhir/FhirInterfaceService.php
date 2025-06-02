<?php

namespace Modules\Repositorio\Services\Fhir;

use Illuminate\Support\Facades\Http;

class FhirInterfaceService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = "http://localhost:9090/fhir";
    }

    public function client() : \Illuminate\Http\Client\PendingRequest
    {
        return Http::baseUrl($this->baseUrl);
    }
}