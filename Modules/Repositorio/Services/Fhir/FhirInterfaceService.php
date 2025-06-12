<?php

namespace Modules\Repositorio\Services\Fhir;

use Illuminate\Support\Facades\Http;

class FhirInterfaceService
{
    protected string $baseUrl;

    public function __construct()
    {
        $fhirInterfaceUrl = param('REPOSITORIO.FHIR_INTERFACE_URL');

        if(trim($fhirInterfaceUrl) === '') {
            throw new \Exception("Fhir Interface URL is not set in the configuration."); 
        }

        $this->baseUrl = $fhirInterfaceUrl;
    }

    public function client() : \Illuminate\Http\Client\PendingRequest
    {
        return Http::baseUrl($this->baseUrl);
    }
}