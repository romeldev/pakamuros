<?php

namespace Modules\Fhir\Events;

use App\SIGH\Models\Common\Paciente;

class PacienteCuded
{
    public string $action;

    public Paciente $paciente;

    public function __construct(string $action, Paciente $paciente)
    {
        $this->action = $action;
        $this->paciente = $paciente;
    }
}
