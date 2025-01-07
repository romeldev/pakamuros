<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexIntervencionEjecutadaRequest extends FormRequest
{
    public function rules()
    {
        return [
            'IdIntervencionEjecutada'   => 'nullable|integer',
            'IdSeguimiento'             => 'required|integer',
            'IdIntervencion'            => 'required|integer',
            'IdTurno'                   => 'required|integer',
            'IdEstado'                  => 'required|integer',
            'Valor'                     => 'required|integer',
            'FechaHoraEjecucion'        => 'nullable|date',
            'FechaHoraRegistro'         => 'nullable|date',
        ];
    }
}
