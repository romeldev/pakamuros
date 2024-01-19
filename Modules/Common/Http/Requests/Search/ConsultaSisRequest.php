<?php

namespace Modules\Common\Http\Requests\Search;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaSisRequest extends FormRequest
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
            'Opcion' => "required|integer|in:1,2",
        ];

        if($this->Opcion==1) {
            $rules['TipoDocumento'] = "required|integer";
            $rules['NroDocumento'] = "required|digits_between:8,12";
        }

        if($this->Opcion==2) {
            $rules['Disa'] = "required|integer";
            $rules['TipoFormato'] = "required";
            $rules['NroContrato'] = "required|digits_between:8,12";
            $rules['Correlativo'] = "required|integer";
        }


        return $rules;
    }
}
