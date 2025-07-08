<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Emergencia\Models\TriajeVariable;

class EvolucionRequest extends FormRequest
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
            'IdAtencion' => 'required|integer',
            'IdEmpleado' => 'required|integer',
            'SecuenciaEstancia' => 'required|integer',
            'Fecha' => 'required|date',
            'Subjetivo' => 'required',
            'Objetivo' => 'required',
            'Evaluacion' => 'required',

            'Diagnosticos' => 'required|array|min:1',
            // 'Resultados' => 'required|array|min:1',
            // 'Intervenciones' => 'required|array|min:1',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }
}
