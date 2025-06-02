<?php

namespace Modules\Repositorio\Services\Fhir\Handlers;

use Modules\Repositorio\Models\FhirSync;

class DefaultFhirSyncHandler implements FhirSyncHandler
{
    // public function __construct(
    //     protected FhirResourceBuilder $builder,
    //     protected FhirClientService $client,
    // ) {}

    public function handle(FhirSync $sync): void
    {
        dd('DefaultFhirSyncHandler....');

        // $model = resolve_entity_model($sync->entity_type, $sync->entity_id);
        // $resource = $this->builder->build($sync->resource_type, $model);
        // $response = $this->client->send($sync->server, $sync->resource_type, $resource);

        // $location = $response->getHeader('Location')[0] ?? null;
        // $sync->update([
        //     'status' => 'success',
        //     'resource_id' => extract_resource_id($location),
        // ]);
    }
}