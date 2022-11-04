<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\SIGHCommon\Diagnostico;
use App\SIGH\SIGHCommon\Servicio;
use App\SIGH\SIGHMaster\Edad;
use Illuminate\Foundation\Http\FormRequest;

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
            'Tipo' => 'required',
            'Presion' => 'required',
            'Temp' => 'required',
            'Peso' => 'required',
            'Talla' => 'required',
            'Pulso' => 'required',

            // 'Sato2' => 'required',
            // 'Fc' => 'required',
            // 'Fr' => 'required',

            'IdTipoServicio' => 'required',
            'IdServicio' => 'required',
            'SeEnviaAServicio' => 'required|boolean',
            'IdOrigenAtencion' => 'required',
            'IdTipoGravedad' => 'required',
            'IdEmpleado' => 'required',
            // 'IdMotivoAtencion' => 'required',

            // PACIENTE
            'IdDocIdentidad' => 'required',
            'NroDocumento' => 'required|numeric',
            'ApellidosNombres' => 'required',
            'IdTipoEdad' => 'required',
            'IdTipoSexo' => 'required',
            'Edad' => 'required|integer',

            // ANAMNESIS
            // 'MotivoConsulta' => 'required',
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

        if($this->SeEnviaAServicio) {
            $rules['IdServicioEnvio'] = 'required';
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

                if($this->IdServicioEnvio){
                    $servicio = Servicio::find($this->IdServicioEnvio);

                    if( $errors = $servicio->validarSexoYEdad($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad)){
                        foreach($errors as $key => $message) $validator->errors()->add('IdServicioEnvio', $message);
                    }

                    if( $this->IdServicio==$this->IdServicioEnvio ){
                        $validator->errors()->add('IdServicioEnvio', 'No se puede enviar al mismo servicio');
                    }
                }

            });
        }
    }


}
