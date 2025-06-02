<?php

namespace Modules\Repositorio\Services\Fhir\Handlers;

use Modules\Repositorio\Models\FhirSync;

interface FhirSyncHandler
{
    public function handle(FhirSync $sync): void;
}