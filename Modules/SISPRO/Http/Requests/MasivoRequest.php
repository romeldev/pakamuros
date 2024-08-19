<?php

namespace Modules\SISPRO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MasivoRequest extends FormRequest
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
            'Desde' => 'required|date',
            'Hasta' => 'required|date|after_or_equal:Desde',
            'IdServicio' => 'required|integer',
        ];
        return $rules;
    }
}
