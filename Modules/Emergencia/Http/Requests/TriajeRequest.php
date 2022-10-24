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
            'IdServicioEnvio' => 'required',
            'IdOrigenAtencion' => 'required',
            'IdTipoGravedad' => 'required',
            'IdEmpleado' => 'required',
            'IdDiagnosticoIngreso' => 'required',
            'IdSubClasificacionDx' => 'required',
            // 'IdMotivoAtencion' => 'required',

            // PACIENTE
            'IdDocIdentidad' => 'required',
            'NroDocumento' => 'required|numeric',
            'ApellidosNombres' => 'required',
            'IdTipoEdad' => 'required',
            'IdTipoSexo' => 'required',
            'Edad' => 'required|integer',

            // ANAMNESIS
            'MotivoConsulta' => 'required',
            'TiempoEnfermedad' => 'required',
            'Relato' => 'required',
            'Antecedentes' => 'required',
            // 'EFGeneral' => 'required',
            // 'EFRespiratorio' => 'required',
            // 'EFCardiovascular' => 'required',
            // 'EFAbdomen' => 'required',
            // 'EFNeurologico' => 'required',
            // 'EFGenitorurinario' => 'required',
            // 'EFLocomotor' => 'required',
            // 'EFOtros' => 'required',
            // 'Evolucion' => 'required',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $servicio = Servicio::find($this->IdServicioEnvio);
                $diagnostico = Diagnostico::find($this->IdDiagnosticoIngreso);

                if( $errors = $servicio->validarSexoYEdad($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad)){
                    foreach($errors as $key => $message) $validator->errors()->add('IdServicioEnvio', $message);
                }

                if( $errors = $diagnostico->validarSexoYEdad($this->IdTipoSexo, $this->IdTipoEdad, $this->Edad) ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdDiagnosticoIngreso', $message);
                }

                if( $this->IdServicio==$this->IdServicioEnvio ){
                    $validator->errors()->add('IdServicioEnvio', 'No se puede enviar al mismo servicio');
                }
            });
        }
    }


}
