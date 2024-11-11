<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexSolicitudEjecutadaRequest extends FormRequest
{
    public function rules()
    {
        return [
            'IdSolicitudEjecutada' => 'nullable|integer',
            'IdSeguimiento' => 'required|integer',
            'IdReceta' => 'required|integer',
            'IdRecetaItem' => 'required|integer',
            'IdProducto' => 'required|integer',
            'Cantidad' => 'required|integer',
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
