<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\Servicio;
use App\SIGH\SIGHMaster\Edad;
use Illuminate\Foundation\Http\FormRequest;

class AtencionRequest extends FormRequest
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
        $refOrigenes = [21, 22, 35, 55];

        $rules = [
            'IdPaciente' => 'required',
            'IdTipoServicio' => 'required',
            'IdOrigenAtencion' => 'required',
            'IdServicioIngreso' => 'required',
            'IdMedicoIngreso' => 'required',
            'IdTipoGravedad' => 'required',
            'IdFuenteFinanciamiento' => 'required',
            'IdFormaPago' => 'required',
        ];

        if( in_array($this->IdOrigenAtencion, $refOrigenes) ){
            $rules['IdTipoReferenciaOrigen'] = 'required';
            $rules['NroReferenciaOrigen'] = ['required', 'digits:8'];
            $rules['IdEstablecimientoOrigen'] = 'required';
        }

        if( $this->FechaHoraIngreso ){
            $rules['FechaHoraIngreso'] = ['date_format:Y-m-d\TH:i', 'before_or_equal:now'];
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $servicioIngreso = Servicio::find($this->IdServicioIngreso);
                $paciente = Paciente::find($this->IdPaciente);

                // if( $errors = $this->validarCamaRequeridaYDisponible($servicioIngreso) ){
                //     foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                // }

                // if( $errors = $this->validaEdadYSexoSegunServicio($servicioIngreso) ){
                //     foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                // }

                if( $errors = $servicioIngreso->validarSexoYEdad($paciente->IdTipoSexo, $this->IdTipoEdad, $this->Edad) ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdServicioIngreso', $message);
                }
   
            });
        }
    }

    public function validarCamaRequeridaYDisponible(Servicio $servicio)
    {
        $errors = null;

        $changePaciente = false;

        if($this->IdAtencion){
            $atencion = Atencion::find($this->IdAtencion);
            $beforeIdPaciente = $atencion->IdPaciente;
            $changePaciente = $beforeIdPaciente!=$this->IdPaciente;
        } 

        // dd($beforeIdPaciente, $this->IdPaciente);

        if($servicio->EsObservacionEmergencia==1) {
            if(!$this->IdCamaIngreso){
                $errors['IdCamaIngreso'][] = 'La cama de ingreso es requerida';
            }
        }

        if($this->IdCamaIngreso) {
            $cama = Cama::find($this->IdCamaIngreso);

            // si el paciente cambia no se valida la cama ya que en la actualizacion de datos se liberara
            if($changePaciente==false){
                if( $cama && $cama->IdEstadoCama!=1 && $cama->IdPaciente!=$this->IdPaciente ){
                    $errors['IdCamaIngreso'][] = 'La cama de no esta disponible';
                }
            }
        }

        return $errors;
    }

    public function validaEdadYSexoSegunServicio(Servicio $servicio)
    {
        $errors = null;
        $factor = Edad::factorDias()[$this->IdTipoEdad]?? 0;

        $edadEnDias = $this->Edad * $factor;

        if( !($edadEnDias >= $servicio->MinimaEdad && $edadEnDias <= $servicio->maximaEdad)) {
            $errors['IdServicioIngreso'][] = "La edad del paciente no aplica en este servicio";
        }

        if( $servicio->soloTipoSexo!=3 && $servicio->soloTipoSexo!=$this->IdTipoSexo ) {
            $errors['IdServicioIngreso'][] = "El sexo del paciente no aplica en este servicio";
        }

        return $errors;
    }
}
