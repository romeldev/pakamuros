<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtencionDiagnosticoDeleteRequest extends FormRequest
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

        ];

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                if($errors = $this->diagnosticoUsado()){
                    foreach($errors as $key => $message) $validator->errors()->add('IdDiagnostico', $message);
                }
            });
        }
    }


    public function diagnosticoUsado()
    {
        $errors = null;
        $atencionDiagnostico = $this->route('atencionDiagnostico');
        $atencion = $atencionDiagnostico->atencion;

        $recetas = $atencion->RecetasFarm()->whereHas('Detalles', function($q) use($atencionDiagnostico) {
            return $q->where('idDiagnostico', $atencionDiagnostico->IdDiagnostico);
        })->get();

        $ordenes = $atencion->RecetasServ()->whereHas('Detalles', function($q) use($atencionDiagnostico) {
            return $q->where('idDiagnostico', $atencionDiagnostico->IdDiagnostico);
        })->get();

        if($recetas->count()) {
            $errors['IdDiagnostico'][] = "El diagnóstico esta asociado en las Recetas de Farmacia (".$recetas->pluck('idReceta')->implode(',').")";
        }

        if($ordenes->count()) {
            $errors['IdDiagnostico'][] = "El diagnóstico esta asociado en las Solicitudes Médicas (".$recetas->pluck('idReceta')->implode(',').")";
        }

        return $errors;
    }
}
