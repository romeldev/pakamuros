<?php

namespace Modules\Common\Http\Requests\Search;

use Illuminate\Foundation\Http\FormRequest;

class ColegioMedicoRequest extends FormRequest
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
            'TipoConsulta' => "required",
        ];

        if ($this->TipoConsulta == 'NroColegiatura') {
            $rules['NroColegiatura'] = "required";
        } else {
            $rules['ApellidoPaterno'] = "required";
            $rules['ApellidoMaterno'] = "required";
            $rules['Nombres'] = "required";
        }
        return $rules;
    }
}
