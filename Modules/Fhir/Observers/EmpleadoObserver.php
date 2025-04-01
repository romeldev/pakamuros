<?php

namespace Modules\Fhir\Observers;

use Modules\Common\Models\Empleado;
use Modules\Fhir\Jobs\SyncResourceToServer;
use Modules\Fhir\Models\SyncResource;
use Modules\Fhir\Transformers\PractitionerTransform;

class EmpleadoObserver
{
    public function created(Empleado $empleado)
    {
        if(!$empleado->medico->IdMedico) return;
        $payload = PractitionerTransform::modelToResource($empleado);
        $record = SyncResource::updateOrCreate(
            [
                'model_type' => 'Empleado',
                'model_id' => $empleado->IdEmpleado,
                'resource_type' => 'Practitioner',
            ],
            [
                'status' => SyncResource::STATUS_PENDING,
                'payload' => $payload,
            ]
        );
        dispatch(new SyncResourceToServer($record->id));
    }

    public function updated(Empleado $empleado)
    {
        if(!$empleado->medico->IdMedico) return;
        $payload = PractitionerTransform::modelToResource($empleado);
        $record = SyncResource::updateOrCreate(
            [
                'model_type' => 'Empleado',
                'model_id' => $empleado->IdEmpleado,
                'resource_type' => 'Practitioner',
            ],
            [
                'status' => SyncResource::STATUS_PENDING,
                'payload' => $payload,
            ]
        );
        dispatch(new SyncResourceToServer($record->id));
    }

    public function deleted(Empleado $empleado)
    {
        if(!$empleado->medico->IdMedico) return;
        // event(new EmpleadoCuded('delete', $empleado));
    }
}
