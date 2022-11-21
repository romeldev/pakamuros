<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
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
            'IdOrdenDx' => 'required',
            'IdSubClasificacionDx' => 'required',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $atencion = Atencion::find($this->IdAtencion);
                $diagnostico = Diagnostico::find($this->IdDiagnostico);

                if( $errors = $diagnostico->validarSexoYEdad($atencion->paciente->IdTipoSexo, $atencion->IdTipoEdad, $atencion->Edad) ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdDiagnostico', $message);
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
}
