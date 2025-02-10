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
            'Correlativo' => 'required|digits:5',
            'Periodo' => [
                'required',
                'date:Y-m',
                function($attrubte, $value, $fail) {
                    [$anio, $mes] = explode('-', $value);

                    $exists = \DB::connection('sispro')->table('periodos')
                        ->where('Anio', $anio)
                        ->where('Mes', $mes)
                        ->where('IdPeriodo', '<>', $this->IdPeriodo)
                        ->first();

                    if($exists) $fail("El campo $attrubte ya ha sido registrado");
                }
            ],
        ];
        return $rules;
    }
}
