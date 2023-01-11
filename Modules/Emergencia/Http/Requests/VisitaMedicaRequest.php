<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisitaMedicaRequest extends FormRequest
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
            'IdAtencion' => 'required',
            'SecuenciaEstancia' => 'required',
            'IdMedico' => 'required',
            'Fecha' => 'required|date',

            'Data.Subjetivo' => 'required',
            // 'Data.Objetivo' => 'required',
            'Data.Apreciacion' => 'required',
        ];

        return $rules;
    }
}
