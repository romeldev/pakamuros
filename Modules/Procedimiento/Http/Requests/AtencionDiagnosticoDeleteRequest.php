<?php

namespace Modules\Procedimiento\Http\Requests;

use App\SIGH\Models\Maestra\ClasificacionDx;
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
        //$atencion = $atencionDiagnostico->atencion;

        $orden = $atencionDiagnostico->Orden;

        $esDxIngreso= $atencionDiagnostico->IdClasificacionDx == ClasificacionDx::ATENCION_CONSULTA_EXTERNA;

        if($esDxIngreso){

            $recetas = $orden->EsConsultaExterna ? $orden->AtencionProcedimiento->RecetasFarm() : $orden->RecetasFarm();
            $procedimientos = $orden->EsConsultaExterna ? $orden->AtencionProcedimiento->Procedimientos() : $orden->Procedimientos();

            $recetas->whereHas('Detalles', function($q) use($atencionDiagnostico) {
                return $q->where('idDiagnostico', $atencionDiagnostico->IdDiagnostico);
            })->get();

            $procedimientos->where('IdDiagnostico', $atencionDiagnostico->IdDiagnostico)->get();
        } else {
            $recetas = collect();
            $procedimientos = collect();
        }


        if($recetas->count() > 0) {
            $errors['DiagnosticoUsado'][] = "El diagnóstico esta asociado a Recetas de Farmacia (".$recetas->pluck('idReceta')->implode(',').")";
        }


        if($procedimientos->count() > 0) {
            $implode = $orden->EsConsultaExterna ? $procedimientos->pluck('IdAtencionProcedimiento')->implode(',') : $procedimientos->pluck('IdOrdenProcedimiento')->implode(',');
            $errors['DiagnosticoUsado'][] = "El diagnóstico esta asociado a Procedimientos (Registro: ".$implode.")";
        }
        return $errors;
    }
}
