<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexInterconsultaEjecutadaRequest extends FormRequest
{
    public function rules()
    {
        return [
            'IdInterconsultaEjecutada' => 'nullable|integer',
            'IdSeguimiento' => 'required|integer',
            'IdInterconsulta' => 'required|integer',
            'IdTurno' => 'required|integer',
            'IdEstado' => 'required|integer',
            'FechaHoraRegistro' => 'nullable|date',
            'FechaHoraEjecucion' => 'required|date',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                // $this->validateFechaHoraFin($validator);
            });
        }
    }

}
