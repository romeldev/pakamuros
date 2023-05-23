<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Evolucion;
use Illuminate\Foundation\Http\FormRequest;
use sghTiposDiagnostico;

class EvolucionDiagnosticoRequest extends FormRequest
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
        $id = ($model = $this->route('evolucionDiagnostico'))? $model->IdEvolucionDiagnostico: 'NULL';
        
        $rules = [
            'IdEvolucion' => 'required|exists:evoluciones,IdEvolucion',
            'IdDiagnostico' => "required|unique:evolucion_diagnosticos,IdDiagnostico,$id,IdEvolucionDiagnostico,IdEvolucion,$this->IdEvolucion",
            'IdOrdenDx' => 'required',
            'IdSubClasificacionDx' => 'required',
        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                $evolucion = Evolucion::find($this->IdEvolucion);
                $atencion = $evolucion->atencion;

                $diagnostico = Diagnostico::find($this->IdDiagnostico);

                if( $errors = $diagnostico->validarSexoYEdad($atencion->paciente->IdTipoSexo, $atencion->IdTipoEdad, $atencion->Edad) ){
                    foreach($errors as $key => $message) $validator->errors()->add('IdDiagnostico', $message);
                }

                if($errors = $this->diagnosticoUsado()){
                    foreach($errors as $key => $message) $validator->errors()->add('IdDiagnostico', $message);
                }


                // if( $errors = $this->validaDiagnosticoUnico($atencion, $this->IdVisitaMedica) ){
                //     foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                // }

            });
        }
    }

    public function diagnosticoUsado()
    {
        $errors = null;
        $evolucionDiagnostico = $this->route('evolucionDiagnostico');

        if($evolucionDiagnostico) {
            $evolucion = Evolucion::find($this->IdEvolucion);

            if($this->IdDiagnostico != $evolucionDiagnostico->IdDiagnostico){
                $recetas = $evolucion->recetasDetallesFarm()->where('idDiagnostico', $evolucionDiagnostico->IdDiagnostico)->count();
                $ordenes = $evolucion->recetasDetallesServ()->where('idDiagnostico', $evolucionDiagnostico->IdDiagnostico)->count();

                if($recetas) $errors['IdDiagnostico'][] = "El diagnóstico esta asociado a una receta(F)";
                if($ordenes) $errors['IdDiagnostico'][] = "El diagnóstico esta asociado a una receta(S)";
            }else{
                // dd('no se ha cambiado el diagnostico');
            }
        }

        return $errors;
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
