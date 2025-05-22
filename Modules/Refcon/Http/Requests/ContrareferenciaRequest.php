<?php

namespace Modules\Refcon\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContrareferenciaRequest extends FormRequest
{   
    public $contrareferencia;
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
        $this->contrareferencia = $this->route('contrareferencia');
        $rules = [
            // Atencion
            // 'IdAtencion' => 'required|integer',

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

            // Responsable
            'Responsable.CodigoDocumento' => 'required|integer|exists:RefDocumentos,Codigo',
            'Responsable.NroDocumento' => 'required|digits_between:8,15',
            'Responsable.ApellidoPaterno' => 'required|string|max:150',
            'Responsable.ApellidoMaterno' => 'required|string|max:150',
            'Responsable.Nombres' => 'required|string|max:150',
            'Responsable.FechaNacimiento' => 'required|date_format:Y-m-d',
            'Responsable.CodigoColegio' => 'required|string|exists:RefColegios,Codigo',
            'Responsable.CodigoProfesion' => 'required|string|exists:RefProfesiones,Codigo',
            'Responsable.CodigoSexo' => 'required|string|in:M,F',

            // Cita
            'Cita.CodigoFinanciador' => 'required|integer|exists:RefFinanciadores,Codigo',
            'Cita.NroSeguro' => 'required|string|max:23',
            'Cita.FechaVenceSeguro' => 'nullable|date_format:Y-m-d',

            // Diagnosticos
            'Diagnosticos' => 'required|array|min:1',
            'Diagnosticos.*.Codigo' => 'required|string|min:4',
            'Diagnosticos.*.CodigoTipoDx' => 'required|string|in:D,P,R',

            // Datos de contrareferencia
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
            'CodigoCalificacion' => 'required|string|exists:RefCalificaciones,Codigo',
            'CalificacionDescripcion' => 'required',

            'Transportes' => 'required|array|min:1|max:1',
            'Transportes.*' => 'required|string|exists:RefTransportes,Codigo',
            
            'NotasObs' => 'nullable|string|max:1500',
            'Recomendaciones' => 'nullable|string|max:500',

            'IdReferenciaOrigen' => 'required|integer',
            'NroReferenciaOrigen' => 'required|string|max:20',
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
        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {
                if(optional($this->contrareferencia)->IsSent ) {
                    $validator->errors()->add('IdCuenta', 'El registro ya no es editable');
                }
            });
        }
    }
}
