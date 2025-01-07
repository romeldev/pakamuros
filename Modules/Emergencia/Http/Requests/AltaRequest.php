<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Maestra\TipoAlta;
use Illuminate\Foundation\Http\FormRequest;

class AltaRequest extends FormRequest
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
            'IdMedico' => 'required',
            'IdServicio' => 'required',

            // VALIDA DATOS DE LA ATENCION
            'IdDestino' => 'required',
            'IdTipo' => 'required',
            'IdCondicion' => 'required',
            'NroActaDef' => 'nullable',

            // diagnosticoEgreso
            'Diagnosticos' => 'required|array|min:1',
            'Diagnosticos.*.IdDiagnostico' => 'required',
            'Diagnosticos.*.IdOrden' => 'required',
            'Diagnosticos.*.SubClasificacion' => 'required',
            // 'Diagnosticos.*.IdSubClasificacion' => 'required',
            
            
        ];

        if( in_array($this->IdDestinoAtencion, [24, 77, 78, 79])){
            $rules['IdTipoReferenciaDestino'] = 'required';
            $rules['IdEstablecimientoDestino'] = 'required';
            // $rules['NroReferenciaDestino'] = 'required';
        }

        if($this->IdTipo != TipoAlta::TRASLADO_HOPITALIZACION){
            $rules['Pronostico'] = 'required';
            $rules['Recomendaciones'] = 'required';
            $rules['Enfermedad'] = 'required';
            $rules['Procedimientos'] = 'required';
            $rules['Tratamientos'] = 'required';
        }

        return $rules;
    }
}
