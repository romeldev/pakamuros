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
            // VALIDA DATOS DE LA ATENCION
            'IdDestinoAtencion' => 'required',
            'IdTipoAlta' => 'required',
            'IdCondicionAlta' => 'required',
            'IdMedicoEgreso' => 'required',

            // diagnosticoEgreso
            'DiagnosticosEgreso' => 'required|array|min:1',
            'DiagnosticosEgreso.*.IdDiagnostico' => 'required',
            'DiagnosticosEgreso.*.IdOrdenDx' => 'required',
            'DiagnosticosEgreso.*.IdSubClasificacionDx' => 'required',
        ];

        if( in_array($this->IdDestinoAtencion, [24, 77, 78, 79])){
            $rules['IdTipoReferenciaDestino'] = 'required';
            $rules['IdEstablecimientoDestino'] = 'required';
            // $rules['NroReferenciaDestino'] = 'required';
        }

        return $rules;
    }
}
