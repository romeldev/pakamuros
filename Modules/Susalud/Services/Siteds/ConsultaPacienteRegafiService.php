<?php

namespace Modules\Susalud\Services\Siteds;

class ConsultaPacienteRegafiService
{
    protected ConsultaRegafiService $consultaRegafiService;

    public function __construct(ConsultaRegafiService $consultaRegafiService)
    {
        $this->consultaRegafiService = $consultaRegafiService;
    }

    public function consultar(array $payload) : ?array
    {
        $res = $this->consultaRegafiService->send($payload, true);
        $detalles = collect($res['detalles'] ?? []);

        // dar prioridad al registro activo
        $paciente = null;
        if($detalles->count()) {
            $paciente = $detalles->firstWhere('esPaciente', 'ACTIVO');
            if(!$paciente) {
                $paciente = $detalles->first();
            }
        }

        return $paciente;
    } 
}
