<?php

namespace Modules\SISPRO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SISPRO\Models\Periodo;

class PaqueteRequest extends FormRequest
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
            'IdPeriodo' => 'required',
            'Correlativo' => 'nullable|digits:5',
            'Fuas' => 'required|array|min:1',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $periodo = Periodo::find($this->IdPeriodo);

                if(!$periodo->FechaApertura) {
                    $validator->errors()->add('IdPeriodo', 'Periodo no aperturado.');
                }

                if($periodo->FechaCierre) {
                    $validator->errors()->add('IdPeriodo', 'El periodo esta cerrado.');
                }

            });
        }
    }
}
