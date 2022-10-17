<?php

namespace Modules\Emergencia\Http\Requests;

use App\Models\Diagnostico;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHMaster\Edad;
use Illuminate\Foundation\Http\FormRequest;
use sghTiposDiagnostico;

class AtencionDiagnosticoRequest extends FormRequest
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
            'IdAtencion' => 'required',
            'IdDiagnostico' => 'required',
            // 'IdTipoDiagnostico' => 'required',
            'IdClasificacionDx' => 'required',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $atencion = Atencion::find($this->IdAtencion);


                if( $errors = $this->validaEdadYSexoEnDiagnostico($atencion) ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }

                if( $errors = $this->validaDiagnosticoUnico($atencion) ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }
            });
        }
    }

    public function validaDiagnosticoUnico(Atencion $atencion)
    {
        $errors = null;

        $diagnosticosIngreso = $atencion->diagnosticos()
            ->where('IdClasificacionDx', sghTiposDiagnostico::sghHospitalizacionIngreso)
            ->where('IdDiagnostico', $this->IdDiagnostico)
            ->where('IdAtencionDiagnostico', '<>', $this->IdAtencionDiagnostico) //modo edicion
            ->count();

        if($diagnosticosIngreso>0){
            $errors['IdDiagnostico'][] = "El diagnostivo ya esta registrado";
        }

        return $errors;
    }

    public function validaEdadYSexoEnDiagnostico(Atencion $atencion)
    {
        $errors = null;
        $paciente = $atencion->paciente;
        $diagnostico = Diagnostico::find($this->IdDiagnostico);

        $factor = Edad::factorDias()[$atencion->IdTipoEdad]?? 0;
        $atencionEdadDias = $atencion->Edad * $factor;
        $pacienteIdTipoSexo = $paciente->IdTipoSexo;

        if($diagnostico->IdTipoSexo!==null && $diagnostico->IdTipoSexo != $pacienteIdTipoSexo){
            $errors['IdDiagnostico'][] = "El sexo del paciente no aplica en este diagnostico";
        }

        if($diagnostico->EdadMaxDias!==null && $diagnostico->EdadMaxDias < $atencionEdadDias){
            $errors['IdDiagnostico'][] = "La edad max. del paciente no aplica en este diagnostico";
        }

        if($diagnostico->EdadMinDias!==null && $diagnostico->EdadMinDias > $atencionEdadDias){
            $errors['IdDiagnostico'][] = "La edad min. del paciente no aplica en este diagnostico";
        }

        return $errors;
    }
}
