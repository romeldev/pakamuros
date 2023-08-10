<?php

namespace Modules\SISPRO\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SISPRO\Models\Maestra\OrigenPersonal;
use Modules\SISPRO\Models\Maestra\TipoAtencion;

class FuaRequest extends FormRequest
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
            'Estado' => 'required|integer|in:1,2',
            'IpressRenaes' => 'required',

            // Personal que atiende
            'PersonalAtiende' => 'required',
            'IdLugarAtencion' => 'required',
            'IdTipoAtencion' => 'required',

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
            'FechaNacimiento' => 'required|date',
            'FechaFallecimiento' => 'nullable|date',
            'AfiliacionDisa' => 'required',
            'AfiliacionTipoFormato' => 'required',
            'AfiliacionNroFormato' => 'required',
            'IdSiasis' => 'required',

            // Datos de la atencion
            'IdCuentas' => 'required|array|min:1',
            'FechaAtencion' => 'required|date',
            'CodigoUps' => 'required',
            'CodigoAutorizacion' => 'nullable',
            'NroFuaVincular' => 'nullable',

            // Concepto Prestacional
            'IdModalidadAtencion' => 'required',
            'CodigoPrestacion' => 'required',

            // Hospitalizacion
            'FechaIngresoHos' => 'nullable|date',
            'FechaAltaHos' => 'nullable|date',
            // 'FechaCorteAdmin' => 'nullable|date',

            // Salida
            'IdDestinoAsegurado' => 'required',

            // Diagnosticos
            'Diagnosticos' => 'required|array|min:1',
            'Diagnosticos.*.CodigoDx' => 'required',
            'Diagnosticos.*.TipoDPR' => 'required',
            'Diagnosticos.*.TipoIE' => 'required',

            //Responsable
            'Responsable.IdEmpleado' => 'required',
            'Responsable.IdTipoDocumento' => 'required',
            'Responsable.NumeroDocumento' => 'required',
            'Responsable.IdTipoPersonal' => 'required',
            // 'Responsable.IdEspecialidad' => 'required',
            'Responsable.EsEgresado' => 'required',
            // 'Responsable.Colegiatura' => 'required',
            // 'Responsable.Rne' => 'required',
        ];


        if( $this->PersonalAtiende == OrigenPersonal::ORFERTA_FLEXIBLE){
            $rules['CodigoOfertaFlexible'] = 'required';
        }

        if( $this->IdTipoAtencion == TipoAtencion::REFERENCIA){
            $rules['OrigenRefRenaes'] = 'required';
            $rules['OrigenRefNumero'] = 'required|digits_between:1,20';
        }

        if( in_array($this->IdModalidadAtencion, [2,3,6]) ){
            $rules['CpAutorizacion'] = 'required';
            $rules['CpMonto'] = ['required', 'regex:/^\d{1,8}(\.\d{1,4})?$/'];
        }

        if( in_array($this->IdDestinoAsegurado, [3,4,5,6]) ){
            $rules['DestinoRefRenaes'] = 'required';
            $rules['DestinoRefNumero'] = 'required|digits_between:1,20';
        }

        if(in_array($this->IdCondicionMaterna, [1, 2])){
            $rules['FechaParto'] = 'date';
        }

        if( $this->IdDestinoAsegurado == 9 ){
            $rules['FechaCorteAdmin'] = 'required|date';
        }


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
            $rules['Procedimientos.*.IdTipoPersonal'] = 'required|string';
            // $rules['Procedimientos.*.IdTipoEmpleado'] = 'required|string|length:4';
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

        if(count($this->Medicamentos)==0 && count($this->Insumos)==0 && count($this->Procedimientos)==0 ){
            $rules['NoTieneConsumos'] = 'required';
        }

        return $rules;
    }

    // public function withValidator($validator)
    // {
    //     if( !$validator->fails() ) {
    //         $validator->after(function ($validator) {

    //         });
    //     }
    // }
}
