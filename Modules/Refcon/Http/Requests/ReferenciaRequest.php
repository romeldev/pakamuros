<?php

namespace Modules\Refcon\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Models\Maestro\Upss;
use Illuminate\Support\Str;

class ReferenciaRequest extends FormRequest
{   
    public $referencia;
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
        $this->referencia = $this->route('referencia');
        $rules = [
            // 'autor' => 'required',
            // Paciente
            'Paciente.IdPaciente' => 'required|integer',
            'Paciente.CodigoDocumento' => 'required|integer|exists:RefDocumentos,Codigo',
            'Paciente.NroDocumento' => 'required|digits_between:8,15',
            'Paciente.ApellidoPaterno' => 'required|string|max:150',
            'Paciente.ApellidoMaterno' => 'nullable|string|max:150',
            'Paciente.Nombres' => 'required|string|max:150',
            'Paciente.CodigoSexo' => 'required|string|in:M,F',
            'Paciente.FechaNacimiento' => 'required|date_format:Y-m-d',
            'Paciente.NroHistoria' => 'required|string|max:15',
            'Paciente.Direccion' => 'required|string|max:150',
            'Paciente.UbigeoReniec' => 'required_if:Paciente.CodigoDocumento,1|string|size:6',
            'Paciente.UbigeoActual' => 'nullable|string|size:6',
            'Paciente.Celular' => 'nullable|string|size:9',

            // ResponsableReferencia
            'ResponsableSolicitud.CodigoDocumento' => 'required|integer|exists:RefDocumentos,Codigo',
            'ResponsableSolicitud.NroDocumento' => 'required|digits_between:8,15',
            'ResponsableSolicitud.ApellidoPaterno' => 'required|string|max:150',
            'ResponsableSolicitud.ApellidoMaterno' => 'required|string|max:150',
            'ResponsableSolicitud.Nombres' => 'required|string|max:150',
            'ResponsableSolicitud.FechaNacimiento' => 'required|date_format:Y-m-d',
            'ResponsableSolicitud.CodigoColegio' => 'required|string|exists:RefColegios,Codigo',
            'ResponsableSolicitud.CodigoProfesion' => 'required|string|exists:RefProfesiones,Codigo',
            'ResponsableSolicitud.CodigoSexo' => 'required|string|in:M,F',

            // ResponsableEstab
            'ResponsableEstablecimiento.CodigoDocumento' => 'required|integer|exists:RefDocumentos,Codigo',
            'ResponsableEstablecimiento.NroDocumento' => 'required|digits_between:8,15',
            'ResponsableEstablecimiento.ApellidoPaterno' => 'required|string|max:150',
            'ResponsableEstablecimiento.ApellidoMaterno' => 'required|string|max:150',
            'ResponsableEstablecimiento.Nombres' => 'required|string|max:150',
            'ResponsableEstablecimiento.FechaNacimiento' => 'required|date_format:Y-m-d',
            'ResponsableEstablecimiento.CodigoColegio' => 'required|string|exists:RefColegios,Codigo',
            'ResponsableEstablecimiento.CodigoProfesion' => 'required|string|exists:RefProfesiones,Codigo',
            'ResponsableEstablecimiento.CodigoSexo' => 'required|string|in:M,F',


            // Cita
            'Cita.ResumenAnamnesis' => 'required|string|min:30|max:1000',
            'Cita.ResumenExamenFisico' => 'required|string|min:30|max:900',
            'Cita.Peso' => 'nullable|numeric|max:500',
            'Cita.Talla' => 'nullable|numeric|max:2.5',
            'Cita.Temperatura' => 'required|numeric|min:30|max:49',
            'Cita.Presion' => 'nullable|regex:/^\d{1,3}\/\d{1,3}$/',
            'Cita.FrecuenciaCardiaca' => 'required|integer|min:20|max:350',
            'Cita.FrecuenciaRespiratoria' => 'required|integer|min:5|max:150',
            'Cita.CodigoFinanciador' => 'required|integer|exists:RefFinanciadores,Codigo',
            'Cita.NroSeguro' => 'required|string|max:23',
            'Cita.FechaVenceSeguro' => 'nullable|date_format:Y-m-d',

            // Diagnosticos
            'Diagnosticos' => 'required|array|min:1',
            'Diagnosticos.*.Codigo' => 'required|string|min:4',
            'Diagnosticos.*.CodigoTipoDx' => 'required|string|in:D,P,R',

            // Datos de referencia
            
            'CodigoIpressOrigen' => 'required|string|exists:sigh.Establecimientos,CodigoSusalud',
            'CodigoIpressDestino' => 'required|string|exists:sigh.Establecimientos,CodigoSusalud',
            'CodigoUpssOrigen' => 'required|string|size:6',
            'CodigoUpssDestino' => 'required|string|size:6',
            'FechaRegistro' => 'required|date',

            'CodigoTipoAtencion' => 'required|string|in:R,C',
            'CodigoTipoEnvio' => 'required|string|in:R,C',
            'CodigoTipoRegistro' => 'required|string|exists:RefTiposRegistro,Codigo',
            'CodigoEspecialidad' => 'required|string|exists:RefEspecialidades,Codigo',
            'CodigoCondicion' => 'required|string|exists:RefCondiciones,Codigo',

            'CodigoMotivo' => 'required|integer|exists:RefMotivos,Codigo',
            'MotivoDescripcion' => 'required|string|max:100',
            'Transportes' => 'required|array|min:1|max:1',
            'Transportes.*' => 'required|string|exists:RefTransportes,Codigo',
            'NotasObs' => 'nullable|string|max:1500',
        ];

        // Tratamientos
        if($this->Tratamientos)
        {
            $rules['Tratamientos'] = 'array';
            $rules['Tratamientos.*.Codigo'] = 'required|string|min:4|max:5';
            $rules['Tratamientos.*.Cantidad'] = 'required|integer|lt:100';
            $rules['Tratamientos.*.Frecuencia'] = 'nullable|string|max:20';
            $rules['Tratamientos.*.Periodo'] = 'nullable|integer|lt:10';
            $rules['Tratamientos.*.UnidadTiempo'] = 'nullable|integer|exists:RefUnidadesTiempo,IdUnidadTiempo';
            $rules['Tratamientos.*.CodigoDx'] = 'required|string|min:4';
        }

        // Procedimientos
        if($this->Procedimientos)
        {
            $rules['Procedimientos'] = 'array';
            $rules['Procedimientos.*.Codigo'] = 'required|string|min:3|max:8';
            $rules['Procedimientos.*.Grupo'] = 'required|in:P,I,L,B';
        }

        $upsDestino = Upss::find($this->CodigoUpssDestino);
        $acompania = false;
        if($upsDestino && Str::contains($upsDestino->Descripcion, ['PRIORIDAD 1', 'PRIORIDAD 2'])) $acompania = true;

        // ResponsableAcompania
        if($this['ResponsableAcompania.NroDocumento'] || $acompania){
            $rules['ResponsableAcompania.CodigoDocumento'] = 'required|integer|exists:RefDocumentos,Codigo';
            $rules['ResponsableAcompania.NroDocumento'] = 'required|digits_between:8,15';
            $rules['ResponsableAcompania.ApellidoPaterno'] = 'required|string|max:150';
            $rules['ResponsableAcompania.ApellidoMaterno'] = 'required|string|max:150';
            $rules['ResponsableAcompania.Nombres'] = 'required|string|max:150';
            $rules['ResponsableAcompania.CodigoProfesion'] = 'required|string|exists:RefProfesiones,Codigo';
            $rules['ResponsableAcompania.CodigoColegio'] = 'required|string|exists:RefColegios,Codigo';
            $rules['ResponsableAcompania.CodigoSexo'] = 'required|string|in:M,F';
            $rules['ResponsableAcompania.FechaNacimiento'] = 'required|date_format:Y-m-d';
        }

        if(Carbon::parse($this->Paciente['FechaNacimiento'])->age < 18){
            $rules['ResponsableTutor.CodigoDocumento'] = 'required|integer|exists:RefDocumentos,Codigo';
            $rules['ResponsableTutor.NroDocumento'] = 'required|digits_between:8,15';
            $rules['ResponsableTutor.ApellidoPaterno'] = 'required|string|max:150';
            //$rules['ResponsableTutor.ApellidoMaterno'] = 'required|string|max:150';
            $rules['ResponsableTutor.Nombres'] = 'required|string|max:150';
            //$rules['ResponsableTutor.CodigoSexo'] = 'required|string|in:M,F';
            //$rules['ResponsableTutor.FechaNacimiento'] = 'required|date_format:Y-m-d';
            $rules['ResponsableTutor.Celular'] = 'required';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                if(optional($this->referencia)->IsSent ) {
                    $validator->errors()->add('IdCuenta', 'El registro ya no es editable');
                }
            });
        }
    }
}
