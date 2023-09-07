<?php

namespace Modules\SISPRO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SISPRO\Models\Periodo;

class PeriodoCerrarRequest extends FormRequest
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

        ];
        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $periodo = $this->route('periodo');

                if($periodo->FechaApertura==null) {
                    $validator->errors()->add('PeriodoSinApertura', "El periodo debe estar aperturado antes de cerrarlo");
                }
            });
        }
    }
}
