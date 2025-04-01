<?php

namespace Modules\Fhir\Observers;

use App\SIGH\Models\Common\Paciente;
use Modules\Fhir\Events\PacienteCuded;
use Modules\Fhir\Jobs\SyncResourceToServer;
use Modules\Fhir\Models\SyncResource;
use Modules\Fhir\Transformers\PatientTransform;

class PacienteObserver
{
    public function created(Paciente $paciente)
    {
        // event(new PacienteCuded('create', $paciente));
        $payload = PatientTransform::modelToEntity($paciente);
        $record = SyncResource::updateOrCreate(
            [
                'model_type' => 'Paciente',
                'model_id' => $paciente->IdPaciente,
                'resource_type' => 'Patient',
            ],
            [
                'status' => SyncResource::STATUS_PENDING,
                'payload' => $payload,
            ]
        );
        dispatch(new SyncResourceToServer($record->id));
    }

    public function updated(Paciente $paciente)
    {
        // event(new PacienteCuded('update', $paciente));
        $payload = PatientTransform::modelToEntity($paciente);
        $record = SyncResource::updateOrCreate(
            [
                'model_type' => 'Paciente',
                'model_id' => $paciente->IdPaciente,
                'resource_type' => 'Patient',
            ],
            [
                'status' => SyncResource::STATUS_PENDING,
                'payload' => $payload,
            ]
        );
        dispatch(new SyncResourceToServer($record->id));
    }

    public function deleted(Paciente $paciente)
    {
        dd('PacienteObserver created');
        event(new PacienteCuded('delete', $paciente));
    }
}
