<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtencionEmergenciaRequest extends FormRequest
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
        $rules = [
            // VALIDA DATOS DE LA ATENCION
            'IdMedico' => 'required',
            'FechaRegistro' => 'required|date|date_format:Y-m-d\TH:i',

            'Motivo' => 'required',
            'TE' => 'required',
            'EFGeneral' => 'required',

            // DiagnosticosIngreso
            // 'DiagnosticosIngreso' => 'required|array|min:1',
            // 'DiagnosticosIngreso.*.IdDiagnostico' => 'required',
            // 'DiagnosticosIngreso.*.IdOrdenDx' => 'required',
            // 'DiagnosticosIngreso.*.IdSubclasificacionDx' => 'required',
        ];

        return $rules;
    }
}
