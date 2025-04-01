<?php

namespace Modules\Fhir\Listeners;

use Modules\Fhir\Events\PacienteCuded;
use Modules\Fhir\Jobs\SendFhirResource;
use Modules\Fhir\Models\ModelResource;
use Modules\Fhir\Transformers\PatientTransform;

class GeneratePatient
{
    public function handle(PacienteCuded $event)
    {
        $paciente = $event->paciente;
        $action = $event->action;
        $payload = PatientTransform::modelToEntity($paciente);

        $modelResource = ModelResource::firstOrNew([
            'model_type' => 'Paciente',
            'model_id' => $paciente->IdPaciente,
            'resource_type' => 'Patient',
        ]);

        $modelResource->status = ModelResource::STATUS_PENDING;
        $modelResource->payload = $payload;
        $modelResource->error = null;
        $modelResource->save();

        $delete = $action == 'delete';

        dispatch(new SendFhirResource($modelResource->toArray(), $delete));
    }
}
