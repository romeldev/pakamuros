<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexSolucionAdminRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        return [
            'IdSolucionAdministracion' => 'nullable|integer',
            'IdSolucion' => 'required|integer',
            'IdSeguimiento' => 'required|integer',
            'IdEstado' => 'required|integer',
            'IdTurno' => 'required|integer',
            'FechaHoraRegistro' => 'nullable|date',
            'FechaHoraInicio' => 'required|date|before_or_equal:FechaHoraFin',
            'FechaHoraFin' => 'nullable|date|after_or_equal:FechaHoraInicio',
        ];
    }
}
