<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Servicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Emergencia\Models\Triaje;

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
            // 'IdMotivoAtencion' => 'required',

            // PACIENTE
            'IdDocIdentidad' => 'required',
            'IdTipoEdad' => 'required',
            'IdTipoSexo' => 'required',
            'Edad' => 'required|integer',

            'ApellidoPaterno' => 'required',
            'ApellidoMaterno' => 'required',
            'Nombres' => 'required',


            // SIGNOS VITALES
            'Tipo' => 'required',
            'Presion' => 'required',
            'Temp' => 'required',
            'Peso' => 'required',
            'Talla' => 'required',
            'Pulso' => 'required',
            // 'Sato2' => 'required',
            // 'Fc' => 'required',
            'Fr' => 'required',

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
        ];


        if($this->IdDocIdentidad!=0) { // != SIN DOCUMENTO
            $rules['NroDocumento'] = 'required|numeric';
        }

        if($this->TipoAtencion==Triaje::TA_DERIVACION_SERVICIO){
            $rules['IdServicio'] = 'required';

            if($this->IdServicio && ($servicio = Servicio::find($this->IdServicio))) {
                if($servicio->EsObservacionEmergencia) {
                    $rules['IdCama'] = 'required|exists:sigh.camas,IdCama,IdEstadoCama,1';
                }
            }
        }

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


}
