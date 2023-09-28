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
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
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


        $solicitudesProcedimientos = $atencion->SolicitudesProcedimientos()->where('IdDiagnostico', $atencionDiagnostico->IdDiagnostico)->get();

        $procedimientos = $atencion->Procedimientos()->where('IdDiagnostico', $atencionDiagnostico->IdDiagnostico)->get();

        // dd($recetas->count(), $ordenes->count());

        if($recetas->count()) {
            $errors['DiagnosticoUsado'][] = "El diagnóstico esta asociado en Recetas de Farmacia (".$recetas->pluck('idReceta')->implode(',').")";
        }

        if($ordenes->count()) {
            $errors['DiagnosticoUsado'][] = "El diagnóstico esta asociado en ordenes de Apoyo DX (".$recetas->pluck('idReceta')->implode(',').")";
        }

        if($solicitudesProcedimientos->count()) {
            $errors['DiagnosticoUsado'][] = "El diagnóstico esta asociado en Solicitudes de Proc. (".$solicitudesProcedimientos->pluck('IdSolicitudProc')->implode(',').")";
        }

        if($procedimientos->count()) {
            $errors['DiagnosticoUsado'][] = "El diagnóstico esta asociado en Procedimientos (Registro: ".$procedimientos->pluck('IdAtencionProcedimiento')->implode(',').")";
        }

        return $errors;
    }
}
