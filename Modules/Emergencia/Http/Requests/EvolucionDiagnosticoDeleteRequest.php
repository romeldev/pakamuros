<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Common\EvolucionDiagnostico;
use Illuminate\Foundation\Http\FormRequest;

class EvolucionDiagnosticoDeleteRequest extends FormRequest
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
        $evolucionDiagnostico = $this->route('evolucionDiagnostico');

        if($evolucionDiagnostico) {
            $evolucion = $evolucionDiagnostico->Evolucion;

            $recetas = $evolucion->recetasDetallesFarm()->where('idDiagnostico', $evolucionDiagnostico->IdDiagnostico)->count();
            $ordenes = $evolucion->recetasDetallesServ()->where('idDiagnostico', $evolucionDiagnostico->IdDiagnostico)->count();

            if($recetas) $errors['IdDiagnostico'][] = "El diagnóstico esta asociado a una receta(F)";
            if($ordenes) $errors['IdDiagnostico'][] = "El diagnóstico esta asociado a una receta(S)";
        }

        return $errors;
    }
}
