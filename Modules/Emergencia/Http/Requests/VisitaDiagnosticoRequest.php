<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\VisitaMedica;
use Illuminate\Foundation\Http\FormRequest;
use sghTiposDiagnostico;

class VisitaDiagnosticoRequest extends FormRequest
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
        $id = ($model = $this->route('visitaDiagnostico'))? $model->IdVisitaDiagnostico: 'NULL';

        $rules = [
            'IdVisitaMedica' => 'required|exists:visitas_medicas,IdVisitaMedica',
            'IdDiagnostico' => "required|unique:visita_diagnosticos,IdDiagnostico,$id,IdVisitaDiagnostico,IdVisitaMedica,$this->IdVisitaMedica",
            'IdOrdenDx' => 'required',
            'IdSubClasificacionDx' => 'required',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $visitaMedica = VisitaMedica::find($this->IdVisitaMedica);
                $atencion = $visitaMedica->atencion;

                $diagnostico = Diagnostico::find($this->IdDiagnostico);

                if( $errors = $diagnostico->validarSexoYEdad($atencion->paciente->IdTipoSexo, $atencion->IdTipoEdad, $atencion->Edad) ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdDiagnostico', $message);
                }

                // if( $errors = $this->validaDiagnosticoUnico($atencion, $this->IdVisitaMedica) ){
                //     foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                // }
            });
        }
    }

    public function validaDiagnosticoUnico(Atencion $atencion, $IdVisitaMedica=null)
    {
        $errors = null;

        $diagnosticosIngreso = $atencion->diagnosticos()
            ->where('IdClasificacionDx', sghTiposDiagnostico::sghHospitalizacionIngreso)
            ->where('IdDiagnostico', $this->IdDiagnostico)
            ->where('IdAtencionDiagnostico', '<>', $this->IdAtencionDiagnostico) //modo edicion
            ->when($IdVisitaMedica, function($query) use($IdVisitaMedica){
                return $query->where('IdVisitaMedica', $IdVisitaMedica);
            }, function($query) {
                return $query->whereNull('IdVisitaMedica');
            })
            ->count();

        if($diagnosticosIngreso>0){
            $errors['IdDiagnostico'][] = "El diagnostivo ya esta registrado";
        }

        return $errors;
    }
}
