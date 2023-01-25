<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Evolucion;
use Illuminate\Foundation\Http\FormRequest;
use sghTiposDiagnostico;

class EvolucionPrescripcionRequest extends FormRequest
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
            'IdEvolucion' => 'required|exists:evoluciones,IdEvolucion',
            'Descripcion' => 'required',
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
