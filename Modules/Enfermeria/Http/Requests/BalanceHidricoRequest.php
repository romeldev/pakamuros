<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Enfermeria\Models\BalanceHidrico;

class BalanceHidricoRequest extends FormRequest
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
            'Peso' => 'required|integer',
            'Sc' => 'nullable|integer',
            'IdAtencion' => 'required'
        ];

        $count = BalanceHidrico::where('FechaCierre',null)
                                    ->where('IdAtencion',$this->IdAtencion)
                                    ->count();
        if($count > 0){
            $rules['message'] = 'required';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'message.required' => 'Existe al menos un Balance sin cerrar',
        ];
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }
}
