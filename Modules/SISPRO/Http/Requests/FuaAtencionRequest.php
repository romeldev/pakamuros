<?php

namespace Modules\SISPRO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SISPRO\Models\FuaAtencion;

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
            'OtrosNombres' => 'nullable',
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
            'IdSiasis' => 'required',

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

            // Diagnosticos
            'Diagnosticos' => 'required|array|min:1',
            'Diagnosticos.*.CodigoDx' => 'required',
            'Diagnosticos.*.TipoDPR' => 'required',
            'Diagnosticos.*.TipoIE' => 'required',
        ];

        // TODO: validar que la atencion tenga medicamentos o  procedimientos o ambos
        if(isset($this->Medicamentos[0])){
            $rules['Medicamentos'] = 'required|array|min:1';
            $rules['Medicamentos.*.Codigo'] = 'required';
            $rules['Medicamentos.*.CodigoDx'] = 'required';
            $rules['Medicamentos.*.CantidadPrescrita'] = 'required|numeric|gt:0';
            $rules['Medicamentos.*.CantidadEntregada'] = 'required|numeric|gte:0';
        }

        // TODO: validar que la atencion tenga medicamentos o  procedimientos o ambos
        if(isset($this->Procedimientos[0])){
            $rules['Procedimientos'] = 'required|array|min:1';
            $rules['Procedimientos.*.Codigo'] = 'required';
            $rules['Procedimientos.*.CodigoDx'] = 'required';
            $rules['Procedimientos.*.CantidadPrescrita'] = 'required|numeric|gt:0';
            $rules['Procedimientos.*.CantidadEjecutada'] = 'required|numeric|gte:0';
        }

        // Los insumos son opcionales
        if(isset($this->Insumos[0])){
            $rules['Insumos'] = 'required|array|min:1';
            $rules['Insumos.*.Codigo'] = 'required';
            $rules['Insumos.*.CodigoDx'] = 'required';
            $rules['Insumos.*.CantidadPrescrita'] = 'required|numeric|gt:0';
            $rules['Insumos.*.CantidadEntregada'] = 'required|numeric|gte:0';
        }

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
