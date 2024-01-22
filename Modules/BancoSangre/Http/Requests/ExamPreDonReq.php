<?php

namespace Modules\BancoSangre\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExamPreDonReq extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'                    => 'nullable|numeric',
            'GrupoSanguineo'        => 'nullable|string|max:3',
            'SolicitudId'           => 'required|numeric',
            'TomoPruebaId'          => 'nullable|numeric',
            'ValidoPruebaId'        => 'nullable|numeric',
            'FactorRh'              => 'nullable|string',
            'Titulacion'            => 'nullable|numeric',
            'Score'                 => 'nullable|numeric',
            'Hemoglobina'           => 'nullable|numeric',
            'Hematocrito'           => 'nullable|numeric',
            'FenotipoId'            => 'nullable|numeric',
            'AccesVenosoId'         => 'nullable|numeric',
            'Diferido'              => 'nullable|boolean',
            'MotivoDiferido'        => 'nullable|string'
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->Diferido && !$this->MotivoDiferido) {
                $validator->errors()->add('MotivoDiferido', 'El motivo es requerido');
            }
        });
    }

    public function attributes()
    {
        return [
            'GrupoSanguineo'    => 'Grupo Sanguineo',
            'FactorRh'          => 'Factor RH',
            'SolicitudId'       => 'Solicitud',
            'TomoPruebaId'      => 'Tomo Prueba',
            'ValidoPruebaId'    => 'Valido Prueba',
            'FenotipoId'        => 'Fenotipo',
            'AccesVenosoId'     => 'Acceso Venoso',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
