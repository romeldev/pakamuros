<?php

namespace Modules\Emergencia\Http\Requests;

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

            'Pronostico' => 'required',
            'Recomendaciones' => 'required',
            'Enfermedad' => 'required',
            'Procedimientos' => 'required',
            'Tratamientos' => 'required',
        ];

        if( in_array($this->IdDestinoAtencion, [24, 77, 78, 79])){
            $rules['IdTipoReferenciaDestino'] = 'required';
            $rules['IdEstablecimientoDestino'] = 'required';
            // $rules['NroReferenciaDestino'] = 'required';
        }

        return $rules;
    }
}
