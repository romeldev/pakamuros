<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KardexMedicamentoAdminRequest extends FormRequest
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
            'IdMedicamentoAdministracion' => 'nullable|integer',
            'IdMedicamento' => 'required|integer',
            'IdSeguimiento' => 'required|integer',
            'IdEstado' => 'required|integer',
            'IdTurno' => 'required|integer',
            'FechaHoraAdministracion' => 'nullable|date',
            'FechaHoraRegistro' => 'nullable|date',
        ];
    }
}
