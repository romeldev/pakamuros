<?php

namespace Modules\Programacion\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Programacion\Models\PeriodoProgramacion;

class PeriodoProgramacionRequest extends FormRequest
{


    public function rules()
    {
        $rules = [];
        return $rules;
    }


    public function authorize()
    {
        return true;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                $anio =explode('-', $this->AnioMes)[0];
                $mes =explode('-', $this->AnioMes)[1];

                $periodo  = PeriodoProgramacion::where('Anio',$anio)
                            ->where('Mes',$mes)
                            ->where('IdPeriodoProgramacion','<>',$this->IdPeriodoProgramacion)
                            ->first();
                if($periodo){
                    $validator->errors()->add('AnioMes', 'Periodo ya registrado');
                    return;
                }
            });
        }
    }

}
