<?php

namespace Modules\CentroQuirurgico\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Emergencia\Models\TriajeVariable;

class SignoVitalRequest extends FormRequest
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
            //'Ekg'=> ['nullable', 'numeric' ],
            'IdTipoRespiracion'=> "required",
            'Pam' => "required",
            // 'Co2' => "required",
            // 'Pvc' => "required",
            // 'Biss' => "required",
        ];

        $rules = $this->validarValoresNormales($rules);

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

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


}
