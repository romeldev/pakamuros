<?php

namespace Modules\SISPRO\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Foundation\Http\FormRequest;
use Modules\SISPRO\Models\Generador;
use Modules\SISPRO\Models\Maestra\OrigenPersonal;
use Modules\SISPRO\Models\Maestra\TipoAtencion;
use Modules\SISPRO\Rules\UnicoCodigoDetalleFua;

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
        $id = ($model = $this->route('fua'))? $model->IdFua: 'NULL';

        // dd($id);

        $rules = [
            'IdEstado' => 'required|integer',
            'IpressRenaes' => 'required',

            // Personal que atiende
            'PersonalAtiende' => 'required',
            'IdLugarAtencion' => 'required',
            'IdTipoAtencion' => 'required',

            // Datos del asegurado/Usuario
            'IdTipoDocumento' => 'required',
            // 'NumeroDocumento' => 'required|string|max:10',
            'NumeroHistoria' => 'required',

            // 'ApellidoPaterno' => 'required',
            // 'ApellidoMaterno' => 'required',

            'ApellidoPaterno' => 'required_without:ApellidoMaterno',
            'ApellidoMaterno' => 'required_without:ApellidoPaterno',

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
            'IdAtencion' => "required|integer|unique:sispro.fuas,IdAtencion,$id,IdFua",
            'FechaAtencion' => 'required|date',
            // 'CodigoUps' => 'required',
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
            // 'IdDestinoAsegurado' => 'required',

            // Diagnosticos
            // 'Diagnosticos' => 'required|array|min:1',
            // 'Diagnosticos.*.CodigoDx' => 'required|exists:sispro.m_diagnosticos,Codigo',
            // 'Diagnosticos.*.TipoDPR' => 'required',
            // 'Diagnosticos.*.TipoIE' => 'required',

            //Responsable
            // 'Responsable.IdEmpleado' => 'required',
            // 'Responsable.IdTipoDocumento' => 'required',
            // 'Responsable.NumeroDocumento' => 'required',
            // 'Responsable.IdTipoPersonal' => 'required',
            

            // 'Smis' => 'nullable|array|min:0',
            // 'Smis.*.Codigo' => 'required',
            // 'Smis.*.Resultado' => 'required',

            'Observacion' => 'nullable|string|max:250',

            'CodigoAutorizacion' => 'nullable|regex:/^\d+-\d+-\d+$/',
            'FuaVinculado' => 'nullable|regex:/^\d+-\d+-\d+$/',
        ];

        if($this->IdTipoDocumento!=2) {
            $rules['NumeroDocumento'] = 'required|string|max:10';
        }

        if(isset($this->Smis[0])){
            $rules['Smis'] = 'required|array|min:1';
            $rules['Smis.*.Codigo'] = 'required';
            $rules['Smis.*.Resultado'] = "required";
        }


        if($this->IdTipoAtencion==TipoAtencion::AMBULATORIA){
            $rules['CodigoUps'] = 'required';

            //$rules['CodigoPrestacion'] = 'required';

            if(!$this->Manual){
                $rules['IdDestinoAsegurado'] = 'required';
            }

            $rules['Responsable.IdEmpleado'] = 'required';
            $rules['Responsable.IdTipoDocumento'] = 'required';
            $rules['Responsable.NumeroDocumento'] = 'required';
            $rules['Responsable.IdTipoPersonal'] = 'required';
            $rules['Responsable.EsEgresado'] = 'required';

            if(!$this->Manual){
                $rules['Diagnosticos'] = ['required', 'array', 'min:1',  new UnicoCodigoDetalleFua('CodigoDx')];
                $rules['Diagnosticos.*.CodigoDx'] = 'required|exists:sispro.m_diagnosticos,Codigo';
                $rules['Diagnosticos.*.TipoDPR'] = 'required';
                $rules['Diagnosticos.*.TipoIE'] = 'required';


                $rules['Responsable.Colegiatura'] = 'required|digits_between:4,8';
                $rules['Responsable.IdEspecialidad'] = 'nullable|digits_between:1,2';
                $rules['Responsable.EsEgresado'] = 'nullable|in:0,1';
                $rules['Responsable.Rne'] = 'nullable|digits_between:4,8';
            }
        }


        if( $this->PersonalAtiende == OrigenPersonal::ORFERTA_FLEXIBLE){
            $rules['CodigoOfertaFlexible'] = 'required';
        }

        if( $this->IdTipoAtencion == TipoAtencion::REFERENCIA){
            $rules['OrigenRefRenaes'] = 'required';
            // $rules['OrigenRefNumero'] = 'required|digits_between:1,20';
            $rules['OrigenRefNumero'] = 'required|max:20|regex:/^\d+-\d+$/';
        }

        if( in_array($this->IdModalidadAtencion, [2,3,6]) ){
            $rules['CpAutorizacion'] = 'required';
            $rules['CpMonto'] = ['required', 'regex:/^\d{1,8}(\.\d{1,4})?$/'];
        }


        if( in_array($this->IdDestinoAsegurado, [3,4,5,6]) ){
            $rules['DestinoRefRenaes'] = 'required';
            // $rules['DestinoRefNumero'] = 'nullable|digits_between:0,20';
            $rules['DestinoRefNumero'] = 'nullable|max:20|regex:/^\d+-\d+$/';
        }

        if(in_array($this->IdCondicionMaterna, [1, 2])){
            $rules['FechaParto'] = 'date';
        }

        if( $this->IdDestinoAsegurado == 9 ){
            $rules['FechaCorteAdmin'] = 'required|date';
        }


        if(!$this->Manual) {
            $codigosDx = collect($this->Diagnosticos)->pluck('CodigoDx')->implode(',');
    
            // TODO: validar que la atencion tenga medicamentos o  procedimientos o ambos
            if(isset($this->Medicamentos[0])){
                $rules['Medicamentos'] = ['required', 'array', 'min:1',  new UnicoCodigoDetalleFua()];
                $rules['Medicamentos.*.Codigo'] = 'required|exists:sispro.m_medicamentos,Codigo';
                $rules['Medicamentos.*.CodigoDx'] = "required|in:{$codigosDx}";
                $rules['Medicamentos.*.CantidadPrescrita'] = 'required|numeric|gt:0';
                $rules['Medicamentos.*.CantidadEntregada'] = 'required|numeric|gte:0|lte:Medicamentos.*.CantidadPrescrita';
            }
    
            // Los insumos son opcionales
            if(isset($this->Insumos[0])){
                $rules['Insumos'] = ['required', 'array', 'min:1',  new UnicoCodigoDetalleFua()];
                $rules['Insumos.*.Codigo'] = "required|exists:sispro.m_insumos,Codigo";
                $rules['Insumos.*.CodigoDx'] = "required|in:{$codigosDx}";
                $rules['Insumos.*.CantidadPrescrita'] = 'required|numeric|gt:0';
                $rules['Insumos.*.CantidadEntregada'] = 'required|numeric|gte:0|lte:Insumos.*.CantidadPrescrita';
            }
    
            // TODO: validar que la atencion tenga medicamentos o  procedimientos o ambos
            if(isset($this->Procedimientos[0])){
                $rules['Procedimientos'] = ['required', 'array', 'min:1',  new UnicoCodigoDetalleFua()];
                $rules['Procedimientos.*.Codigo'] = "required|exists:sispro.m_cpts,Codigo";
                $rules['Procedimientos.*.CodigoCPMS'] = 'required|exists:sispro.m_cpms,Codigo';
                $rules['Procedimientos.*.CodigoDx'] = "required|in:{$codigosDx}";
                $rules['Procedimientos.*.CantidadPrescrita'] = 'required|numeric|gt:0';
                $rules['Procedimientos.*.CantidadEjecutada'] = 'nullable|numeric|gte:0|lte:Procedimientos.*.CantidadPrescrita';
                $rules['Procedimientos.*.IdTipoPersonal'] = 'required|string';
                // $rules['Procedimientos.*.IdTipoEmpleado'] = 'required|string|length:4';
            }
    
            if($this->CodigoIE) {
                $rules['IdNivelIE'] = 'required';
                $rules['IdGradoIE'] = 'required';
                $rules['IdTurnoIE'] = 'required';
                $rules['SeccionIE'] = 'required';
            }

            if($this->IdTipoAtencion==TipoAtencion::AMBULATORIA){
                if(count($this->Medicamentos)==0 && count($this->Insumos)==0 && count($this->Procedimientos)==0 ){
                    $rules['NoTieneConsumos'] = 'required';
                }
            }
        }



        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                // validar que el fua siguiente sea menor que el tope maximo
                $this->validarFuaSiguiente();
                $this->validarDestinoAtencion();
            });
        }
    }

    public function validarFuaSiguiente()
    {
        $generador = Generador::first();

        $final = $generador->NumeroFinal;
        $actual = $generador->UltimoGenerado;

        if($actual+1 > $final){
            $this->validator->errors()->add('NroFormato', 'Se ha alcanzado el tope correlativo FUA');
        }
    }

    public function validarEspecialidad()
    {
        if($this->Responsable['IdEspecialidad']){
            $esEgresado = trim($this->Responsable['EsEgresado'])==="0";
            if($esEgresado==false && trim($this->Responsable['Rne'])==="" ){
                $this->validator->errors()->add('Responsable.IdEspecialidad', 'Ingrese el RNE o Marque egresado');
            }
        }
    }

    public function validarDestinoAtencion()
    {
        $atencion = Atencion::with(['DestinoAtencion'])->find($this->IdAtencion);
        if($atencion->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA &&  optional($atencion->DestinoAtencion)->Codigo == 'H'){
            $this->validator->errors()->add('IdAtencion', 'Atención con destino Hospitalización no genera Fua');
        } 
    }
}
