<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubEscalaRangoRequest extends FormRequest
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
        $rango = ($model = $this->route('subescalarango'))? $model->IdRango: 'NULL';

        $rules = [

            'Descripcion' => [
                'required',
                'string',
                'min:5',
                'max:50',
                Rule::unique('EnfRangoSubEscala', 'Descripcion')
                    ->where(fn ($query) => $query->where('IdSubescala', $this->IdSubescala))
                    ->ignore($rango, 'IdRango')
            ],
            'IdSubescala' => 'required|integer',
            'Mayor' => 'required',
            'Menor' => 'required',
            'Color' => 'required|string',

        ];

        return $rules;
    }
}
