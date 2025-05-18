<?php

namespace Modules\Obstetricia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Emergencia\Models\TriajeVariable;

class SignoVitalRequest extends FormRequest
{
    public $atencion;

    public function authorize()
    {
        return true;
    }


    public function rules()
    {   
        $this->atencion = Atencion::find($this->IdAtencion);
        $rules = [
            // SIGNOS VITALES
            'IdAtencion' => ['required'],
            'Temp' => ['required', 'numeric' ],
            'Peso' => ['required', 'numeric' ],
            'Talla' => ['required', 'numeric','gt:3' ],
            'Pulso' => ['required', 'numeric' ],
            'Sato2' => ['required', 'numeric' ],
            'Fc' => ['required', 'numeric' ],
            'Fr' => ['required', 'numeric' ],
            'PresionSistolica' => ['nullable', 'numeric' ],
            'PresionDiastolica' => ['nullable', 'numeric' ],
            'Fecha' => ['required', 'date' ],
            'Pab' => ['nullable', 'numeric' ],
        ];

        $rules = $this->validarValoresNormales($rules);

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $this->validarAlta($validator);
            });
        }
    }

    public function validarValoresNormales($rules)
    {
        $valoresNormales = TriajeValorNormal::valoresNormales($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad);

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::PS) ){
            foreach($rulesTmp as $key => $rule) $rules['PresionSistolica'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::PD) ){
            foreach($rulesTmp as $key => $rule) $rules['PresionDiastolica'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::TEMP) ){
            foreach($rulesTmp as $key => $rule) $rules['Temp'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::PESO) ){
            foreach($rulesTmp as $key => $rule) $rules['Peso'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::TALLA) ){
            foreach($rulesTmp as $key => $rule) $rules['Talla'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::PULSO) ){
            foreach($rulesTmp as $key => $rule) $rules['Pulso'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::FC) ){
            foreach($rulesTmp as $key => $rule) $rules['Fc'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::FR) ){
            foreach($rulesTmp as $key => $rule) $rules['Fr'][] = $rule;
        }

        if( $rulesTmp = $this->validarMinMax($valoresNormales, TriajeVariable::SAT) ){
            foreach($rulesTmp as $key => $rule) $rules['Sato2'][] = $rule;
        }

        return $rules;
    }

    public function validarMinMax($valoresNormales, $keyVN)
    {
        $rules = [];

        if($vnPS = $valoresNormales->firstWhere('IdTriajeVariable', $keyVN)) {

            $min = $vnPS->ValorCoherenteMinimo;
            $max = $vnPS->ValorCoherenteMaximo;

            if($min!==null) {
                $min = (int) $min;
                $rules[] = "gte:$min";
            }

            if($max!==null) {
                $max = (int) $max;
                $rules[] = "lte:$max";
            }
        }
        return $rules;
    }

    public function validarAlta($validator){
        if($this->atencion->FechaEgreso){
            $validator->errors()->add('message', 'El Paciente tiene alta');
        }
    }


}
