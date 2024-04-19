<?php

namespace Modules\Refcon\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContrareferenciaRequest extends FormRequest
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
            // Paciente
            'Paciente.IdPaciente' => 'required|integer',
            'Paciente.IdTipoDocumento' => 'required|integer|exists:RefTiposDocumento,IdTipoDocumento',
            'Paciente.NroDocumento' => 'required|digits_between:8,15',
            'Paciente.ApellidoPaterno' => 'required|string|max:150',
            'Paciente.ApellidoMaterno' => 'nullable|string|max:150',
            'Paciente.Nombres' => 'required|string|max:150',
            'Paciente.IdTipoSexo' => 'required|integer|exists:RefTiposSexo,IdTipoSexo',
            'Paciente.FechaNacimiento' => 'required|date_format:Y-m-d',
            'Paciente.NroHistoria' => 'required|string|max:15',
            'Paciente.Direccion' => 'required|string|max:150',
            'Paciente.IdDistritoReniec' => 'required_if:Paciente.IdTipoDocumento,1|digits_between:5,6',
            'Paciente.IdDistritoActual' => 'nullable|digits_between:5,6',
            'Paciente.Celular' => 'nullable|string|size:9',

            // Responsable
            'Responsable.IdTipoDocumento' => 'required|integer|exists:RefTiposDocumento,IdTipoDocumento',
            'Responsable.NroDocumento' => 'required|digits_between:8,15',
            'Responsable.ApellidoPaterno' => 'required|string|max:150',
            'Responsable.ApellidoMaterno' => 'required|string|max:150',
            'Responsable.Nombres' => 'required|string|max:150',
            'Responsable.FechaNacimiento' => 'required|date_format:Y-m-d',
            'Responsable.IdColegio' => 'required|integer|exists:RefColegios,IdColegio',
            'Responsable.IdProfesion' => 'required|integer|exists:RefProfesiones,IdProfesion',
            'Responsable.IdTipoSexo' => 'required|integer|exists:RefTiposSexo,IdTipoSexo',

            // Cita
            'Cita.IdFinanciador' => 'required|integer|exists:RefFinanciadores,IdFinanciador',
            'Cita.NroSeguro' => 'required|string|max:23',
            'Cita.FechaVenceSeguro' => 'nullable|date_format:Y-m-d',

            // Diagnosticos
            'Diagnosticos' => 'required|array|min:1',
            'Diagnosticos.*.Codigo' => 'required|string|min:4',
            'Diagnosticos.*.IdTipoDx' => 'required|integer|exists:RefTiposDx,IdTipoDx',

            // Datos de contrareferencia
            'IdEstabOrigen' => 'required|integer',
            'IdEstabDestino' => 'required|integer',
            'IdServicioOrigen' => 'required|string|size:6',
            'IdServicioDestino' => 'required|string|size:6',
            'FechaRegistro' => 'required|date',
            'IdTipoAtencion' => 'required|integer|exists:RefTiposAtencion,IdTipoAtencion',
            'IdTipoEnvio' => 'required|integer|exists:RefTiposEnvio,IdTipoEnvio',
            'IdTipoRegistro' => 'required|integer|exists:RefTiposRegistro,IdTipoRegistro',
            'IdEspecialidad' => 'required|integer|exists:RefEspecialidades,IdEspecialidad',
            'IdCondicionPacienteCon' => 'required|integer|exists:RefCondicionesPacienteCon,IdCondicionPacienteCon',

            'IdCalificacionReferencia' => 'required|integer|exists:RefCalificacionesReferencia,IdCalificacionReferencia',
            'CalificacionReferenciaComentario' => 'required',

            'Transportes' => 'required|array|min:1|max:1',
            'Transportes.*' => 'required|integer|exists:RefTiposTransporte,IdTipoTransporte',
            
            'NotasObs' => 'nullable|string|max:1500',
            'Recomendaciones' => 'nullable|string|max:500',

            'IdReferenciaOrigen' => 'required|integer',
            'NroReferenciaOrigen' => 'required',
        ];

        // Tratamientos
        if($this->Tratamientos)
        {
            $rules['Tratamientos'] = 'array';
            $rules['Tratamientos.*.Codigo'] = 'required|string|min:4|max:5';
            $rules['Tratamientos.*.Cantidad'] = 'required|integer|lt:10';
            $rules['Tratamientos.*.Frecuencia'] = 'required|string|max:20';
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

            });
        }
    }
}
