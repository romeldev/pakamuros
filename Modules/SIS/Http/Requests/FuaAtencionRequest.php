<?php

namespace Modules\SIS\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SIS\Models\FuaAtencion;

class FuaAtencionRequest extends FormRequest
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


            // 'Diagnosticos' => 'required|array|min:1',
            'IpressRenaes' => 'required',

            // Personal que atiende
            'PersonalAtiende' => 'required',
            'CodigoOfertaFlexible' => 'required_if:PersonalAtiende,' . FuaAtencion::PA_OFERTAFLEX . '|nullable',
            'IdLugarAtencion' => 'required',
            'IdTipoAtencion' => 'required',
            'OrigenRefRenaes' => 'nullable',
            'OrigenRefNumero' => 'required_with:OrigenRefRenaes',

            // Datos del asegurado/Usuario
            'IdTipoDocumento' => 'required',
            'NumeroDocumento' => 'required',
            'NumeroHistoria' => 'required',
            'ApellidoPaterno' => 'required',
            'ApellidoMaterno' => 'required',
            'PrimerNombre' => 'required',
            'OtrosNombres' => 'required',
            'IdSexo' => 'required',
            'IdEtnia' => 'required',
            'IdEdad' => 'required',
            'Edad' => 'required',
            'IdCondicionMaterna' => 'required',
            'FechaParto' => 'nullable|date',
            'FechaNacimiento' => 'required|date',
            'FechaFallecimiento' => 'nullable|date',
            'AfiliacionDisa' => 'required',
            'AfiliacionTipoFormato' => 'required',
            'AfiliacionNroFormato' => 'required',

            // Datos de la atencion
            'IdAtencion' => 'required',
            'FechaAtencion' => 'required|date',
            'CodigoUps' => 'required',
            'CodigoAutorizacion' => 'nullable',
            'NroFuaVincular' => 'nullable',

            // Concepto Prestacional
            'IdModalidadAtencion' => 'required',
            'CpAutorizacion' => 'nullable',
            'CpMonto' => 'nullable',
            'CodigoPrestacion' => 'required',

            // Hospitalizacion
            'FechaIngresoHos' => 'nullable|date',
            'FechaAltaHos' => 'nullable|date',
            'FechaCorteAdmin' => 'nullable|date',

            // Salida
            'IdDestinoAsegurado' => 'required',
            'DestinoRefRenaes' => 'nullable',
            'DestinoRefNumero' => 'required_with:DestinoRefRenaes',
        ];

        if($this->CodigoIE) {
            $rules['IdNivelIE'] = 'required';
            $rules['IdGradoIE'] = 'required';
            $rules['IdTurnoIE'] = 'required';
            $rules['SeccionIE'] = 'required';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

            });
        }
    }
}
