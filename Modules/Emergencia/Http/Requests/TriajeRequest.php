<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Servicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\Triaje;
use Modules\Emergencia\Models\TriajeValorNormal;
use Modules\Emergencia\Models\TriajeVariable;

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
            'IdServicioTriaje' => 'required',
            'TipoAtencion' => [ 'required', 'in:'.Triaje::tiposAtencion()->implode('value', ',') ],
            'IdTipoServicio' => 'required',
            'IdOrigenAtencion' => 'required',
            'IdTipoGravedad' => 'required',
            'IdEmpleado' => 'required',
            // 'IdAsistente' => 'required',

            // PACIENTE
            'IdDocIdentidad' => 'required',
            'IdTipoEdad' => 'required',
            'IdTipoSexo' => 'required',
            'Edad' => 'required|integer',

            'ApellidoPaterno' => 'required',
            'ApellidoMaterno' => 'required',
            'Nombres' => 'required',


            // SIGNOS VITALES
            'Tipo' => ['required', 'numeric' ],
            'Temp' => ['required', 'numeric' ],
            'Peso' => ['required', 'numeric' ],
            'Talla' => ['required', 'numeric' ],
            'Pulso' => ['required', 'numeric' ],
            'Sato2' => ['required', 'numeric' ],
            'Fc' => ['required', 'numeric' ],
            'Fr' => ['required', 'numeric' ],
            'PresionSistolica' => ['required', 'numeric' ],
            'PresionDiastolica' => ['required', 'numeric' ],

            // ANAMNESIS
            'MotivoConsulta' => 'required',
            // 'TiempoEnfermedad' => 'required',
            // 'Relato' => 'required',
            // 'Antecedentes' => 'required',
            // 'EFGeneral' => 'required',
            // 'EFRespiratorio' => 'required',
            // 'EFCardiovascular' => 'required',
            // 'EFAbdomen' => 'required',
            // 'EFNeurologico' => 'required',
            // 'EFGenitorurinario' => 'required',
            // 'EFLocomotor' => 'required',
            // 'EFOtros' => 'required',
            // 'Evolucion' => 'required',

            'diagnosticos' => 'required|array|min:1',
            'diagnosticos.*.IdDiagnostico' => 'required',
            'diagnosticos.*.IdSubclasificacionDx' => 'required',

            // New
            'IdCausaExternaMorbilidad' => 'required',
        ];

        if($this->Telefono) {
            $rules['Telefono'] = ['digits_between:6,15'];
        }

        if($this->IdDocIdentidad!=0) { // CON DOCUMENTO
            $rules['NroDocumento'] = 'required|numeric';
            $rules['FechaNacimiento'] = 'required';
        }

        if($this->TipoAtencion==Triaje::TA_DERIVACION_SERVICIO){
            $rules['IdServicio'] = 'required';

            if($this->IdServicio && ($servicio = Servicio::find($this->IdServicio))) {
                if($servicio->EsObservacionEmergencia) {
                    $rules['IdCama'] = 'required|exists:sigh.camas,IdCama,IdEstadoCama,1';
                }
            }
        }


        $rules = $this->validarValoresNormales($rules);


        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                // $diagnostico = Diagnostico::find($this->IdDiagnosticoIngreso);
                $diagnosticos = Diagnostico::whereIn('IdDiagnostico', collect($this->diagnosticos)->pluck('IdDiagnostico'))->get();

                foreach($this->diagnosticos as $index => $tDiagnostico)
                {
                    $diagnostico = $diagnosticos->firstWhere('IdDiagnostico', $tDiagnostico['IdDiagnostico']);

                    $errors = $diagnostico->validarSexoYEdad($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad);

                    if( $errors = $diagnostico->validarSexoYEdad($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad) ){
                        foreach($errors as $key => $message) $validator->errors()->add("diagnosticos.$index.IdDiagnostico", $message);
                    }
                }

                if( $this->TipoAtencion == Triaje::TA_CONSULTA_RAPIDA){
                    $servicio = Servicio::find($this->IdServicioTriaje);
                    if( $errors = $servicio->validarSexoYEdad($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad)){
                        foreach($errors as $key => $message) $validator->errors()->add('IdServicioTriaje', $message);
                    }
                }

                if( $this->TipoAtencion == Triaje::TA_DERIVACION_SERVICIO){
                    $servicio = Servicio::find($this->IdServicio);
                    if( $errors = $servicio->validarSexoYEdad($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad)){
                        foreach($errors as $key => $message) $validator->errors()->add('IdServicio', $message);
                    }
                }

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
