<?php

namespace Modules\SISPRO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\SISPRO\Models\Periodo;

class PeriodoRequest extends FormRequest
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
            'Periodo' => 'required|date:Y-m',
            'Correlativo' => 'required|digits:5',
        ];
        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $parts = explode('-', $this->Periodo);
                $exists = Periodo::where('Anio', $parts[0])->where('Mes', $parts[1])->where('IdPeriodo', '<>', $this->IdPeriodo)->first();
                if($exists) {
                    $validator->errors()->add('Periodo', 'El periodo ya existe');
                }
            });
        }
    }
}
