<?php

namespace Modules\Refcon\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReferenciaRequest extends FormRequest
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
            'Paciente.IdTipoDocumento' => 'required|digits_between:1,2',
            'Paciente.NroDocumento' => 'required|digits_between:8,15',
            'Paciente.ApellidoPaterno' => 'required|string|max:150',
            'Paciente.ApellidoMaterno' => 'nullable|string|max:150',
            'Paciente.Nombres' => 'required|string|max:150',
            'Paciente.IdSexo' => 'required|in:M,F',
            'Paciente.FechaNacimiento' => 'required|date_format:Y-m-d',
            'Paciente.NroHistoria' => 'required|string|max:15',
            'Paciente.Direccion' => 'required|string|max:150',
            'Paciente.IdDistritoActual' => 'nullable|digits_between:5,6',
            'Paciente.IdDistritoReniec' => 'required|digits_between:5,6',
            'Paciente.Celular' => 'nullable|string|size:9',

            // ResponsableReferencia
            'ResponsableReferencia.IdTipoDocumento' => 'required|digits_between:1,2',
            'ResponsableReferencia.NroDocumento' => 'required|digits_between:8,15',
            'ResponsableReferencia.ApellidoPaterno' => 'required|string|max:150',
            'ResponsableReferencia.ApellidoMaterno' => 'required|string|max:150',
            'ResponsableReferencia.Nombres' => 'required|string|max:150',
            'ResponsableReferencia.IdProfesion' => 'required|string|size:2',
            'ResponsableReferencia.IdColegio' => 'required|string|size:2',
            'ResponsableReferencia.IdSexo' => 'required|in:M,F',
            'ResponsableReferencia.FechaNacimiento' => 'required|date_format:Y-m-d',

            // ResponsableEstab
            'ResponsableEstab.IdTipoDocumento' => 'required|digits_between:1,2',
            'ResponsableEstab.NroDocumento' => 'required|string|max:15',
            'ResponsableEstab.ApellidoPaterno' => 'required|string|max:150',
            'ResponsableEstab.ApellidoMaterno' => 'required|string|max:150',
            'ResponsableEstab.Nombres' => 'required|string|max:150',
            'ResponsableEstab.IdProfesion' => 'required|string|size:2',
            'ResponsableEstab.IdColegio' => 'required|string|size:2',
            'ResponsableEstab.IdSexo' => 'required|in:M,F',
            'ResponsableEstab.FechaNacimiento' => 'required|date_format:Y-m-d',

            // ResponsableAcompania
            'ResponsableAcompania.IdTipoDocumento' => 'nullable|digits_between:1,2',
            'ResponsableAcompania.NroDocumento' => 'nullable|digits_between:8,15',
            'ResponsableAcompania.ApellidoPaterno' => 'nullable|string|max:150',
            'ResponsableAcompania.ApellidoMaterno' => 'nullable|string|max:150',
            'ResponsableAcompania.Nombres' => 'nullable|string|max:150',
            'ResponsableAcompania.IdProfesion' => 'nullable|string|size:2',
            'ResponsableAcompania.IdColegio' => 'nullable|string|size:2',
            'ResponsableAcompania.IdSexo' => 'nullable|in:M,F',
            'ResponsableAcompania.FechaNacimiento' => 'nullable|date_format:Y-m-d',

            // Cita
            'Cita.ResumenAnamnesis' => 'required|string|min:30|max:1000',
            'Cita.ResumenExamenFisico' => 'required|string|min:30|max:900',
            'Cita.Peso' => 'nullable|numeric|max:500',
            'Cita.Talla' => 'nullable|numeric|max:2.5',
            'Cita.Temperatura' => 'required|numeric|min:30|max:49',
            'Cita.Presion' => 'nullable|regex:/^\d{1,3}\/\d{1,3}$/',
            'Cita.FrecuenciaCardiaca' => 'required|integer|min:20|max:350',
            'Cita.FrecuenciaRespiratoria' => 'required|integer|min:5|max:150',

            // Diagnosticos
            'Diagnosticos' => 'required|array|min:1',
            'Diagnosticos.*.Codigo' => 'required|string|min:4',
            'Diagnosticos.*.IdTipoDx' => 'required|in:D,P,R',

            // Tratamientos
            'Tratamientos' => 'nullable|array|min:1',
            'Tratamientos.*.Codigo' => 'required|string|min:4|max:5',
            'Tratamientos.*.Cantidad' => 'required|integer|lt:10',
            'Tratamientos.*.Frecuencia' => 'required|string|max:20',
            'Tratamientos.*.Periodo' => 'nullable|integer|lt:10',
            'Tratamientos.*.UnidadTiempo' => 'nullable|integer',
            'Tratamientos.*.CodigoDx' => 'required|string|min:4',

            // Procedimientos
            'Procedimientos' => 'nullable|array|min:1',
            'Procedimientos.*.Codigo' => 'required|string|min:3|max:5',
            'Procedimientos.*.Grupo' => 'required|in:P,I,L',

            // Datos de referencia

            'IdEstabOrigen' => 'required|string|min:5|max:6',
            'IdEstabDestino' => 'required|string|min:5|max:6',
            'IdServicioOrigen' => 'required|string|size:6',
            'IdServicioDestino' => 'required|string|size:6',
            'IdServicioDestino' => 'required|string|size:6',
            'IdEspecialidad' => 'required|string|size:6',
            'FechaHora' => 'required|date',
            'IdTipoAtencion' => 'required|in:R,C',
            'IdEnvio' => 'required|in:R,C',
            'IdCondicionPaciente' => 'required|in:E,M,G',
            'FgRegistro' => 'required|in:1,2,3,4,5,6',

            'autor' => 'required',
        ];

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
