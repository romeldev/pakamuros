<?php

namespace Modules\Repositorio\Services\Fhir;

use Modules\Repositorio\Jobs\FhirSyncJob;
use Modules\Repositorio\Models\FhirSync;

class FhirSyncService
{
    public function register(string $resType, string $entityType, string $entityId, int $serverId): FhirSync
    {
        $sync = FhirSync::firstOrCreate([
            'res_type' => $resType,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'server_id' => $serverId,
        ], [
            'status' => FhirSync::STATUS_PENDING,
        ]);

        if (in_array($sync->status, ['pending', 'failed'])) {
            FhirSyncJob::dispatch($sync->id)->onQueue('fhir');
        }

        return $sync;
    }
}
