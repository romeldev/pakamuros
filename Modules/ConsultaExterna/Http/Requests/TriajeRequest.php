<?php

namespace Modules\ConsultaExterna\Http\Requests;

<<<<<<< HEAD
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Emergencia\Models\TriajeVariable;
=======
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Cita;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Emergencia\Models\TriajeVariable;
use Illuminate\Validation\Rule;
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf

class TriajeRequest extends FormRequest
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
<<<<<<< HEAD
            'IdAtencion' => ['required'],
=======
            'IdAtencion' => [
                'required',
                'integer',
                'exists:sigh.Atenciones,IdAtencion,IdTipoServicio,'.TipoServicio::CONSULTORIOS_EXTERNA
            ],
            'NroHistoria' => ['required'],
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
            'Temperatura' => ['required', 'numeric' ],
            'Peso' => ['required', 'numeric' ],
            'Talla' => ['required', 'numeric' ],
            'Pulso' => ['required', 'numeric' ],
            'SatO2' => ['required', 'numeric' ],
<<<<<<< HEAD
            'FrecCardiaca' => ['required', 'numeric' ],
            'FrecRespiratoria' => ['required', 'numeric' ],
            'PresionSistolica' => ['required', 'numeric' ],
            'PresionDiastolica' => ['required', 'numeric' ],
        ];


=======
            'FrecCardiaca' => [ 'nullable', 'numeric' ],
            'FrecRespiratoria' => ['required', 'numeric' ],
            'PresionSistolica' => ['nullable', 'numeric' ],
            'PresionDiastolica' => ['nullable', 'numeric' ],
        ];

>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
        $rules = $this->validarValoresNormales($rules);

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
<<<<<<< HEAD

=======
                $atencion = Atencion::find($this->IdAtencion);
                if( $atencion->FechaIngreso->format('Y-m-d') !== now()->format('Y-m-d')){
                    // $validator->errors()->add("TriajeFecha", "No es posible agregar los datos, debido a que la fecha de la cita es diferente a la fecha actual");
                }
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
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
