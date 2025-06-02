<?php

namespace Modules\Repositorio\Services\Fhir;

use Modules\Repositorio\Models\FhirSync;
use Modules\Repositorio\Services\Fhir\Handlers\BundleIpsSyncHandler;
use Modules\Repositorio\Services\Fhir\Handlers\DefaultFhirSyncHandler;
use Modules\Repositorio\Services\Fhir\Handlers\FhirSyncHandler;

class FhirSyncHandlerFactory
{
    public function make(FhirSync $sync): FhirSyncHandler
    {
        switch($sync->res_type) {
            case 'Bundle:IPS':
                return app(BundleIpsSyncHandler::class);
            default:
                return app(DefaultFhirSyncHandler::class);
        };
    }
}