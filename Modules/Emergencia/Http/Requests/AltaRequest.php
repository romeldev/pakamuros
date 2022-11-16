<?php

namespace Modules\Emergencia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AltaRequest extends FormRequest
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
            'IdDestinoAtencion' => 'required',
            'IdTipoAlta' => 'required',
            'IdCondicionAlta' => 'required',
            'IdMedicoEgreso' => 'required',
            'DiagnosticosEgreso' => 'required',
        ];

        return $rules;
    }
}
