<?php

namespace Modules\Common\Http\Requests\Search;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaReniecRequest extends FormRequest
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
            'IdTipoDocumento' => "required|integer|in:1",
            'NroDocumento' => "required|digits:8",
        ];
        return $rules;
    }
}
