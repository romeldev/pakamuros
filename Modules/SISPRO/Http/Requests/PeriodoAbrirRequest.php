<?php

namespace Modules\SISPRO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SISPRO\Models\Periodo;

class PeriodoAbrirRequest extends FormRequest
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

                $periodoAbierto = Periodo::whereNotNull('FechaApertura')->whereNull('FechaCierre')->first();
                if($periodoAbierto) {
                    $validator->errors()->add('OtroPeriodoAbierto', "Ya existe una apertura en el periodo de {$periodoAbierto->DescripcionMes} del {$periodoAbierto->Anio}");
                }
            });
        }
    }
}
