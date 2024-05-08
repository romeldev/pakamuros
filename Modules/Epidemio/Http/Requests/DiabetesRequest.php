<?php
namespace Modules\Epidemio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DiabetesRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'Paciente.EESS'                 => 'required',
            'Paciente.IdPaciente'           => 'required|numeric|gt:0',
            'Paciente.NroHistoriaClinica'   => 'required',
            'Paciente.NroFicha'             => 'nullable',
            'Paciente.ApellidoPaterno'      => 'nullable',
            'Paciente.ApellidoMaterno'      => 'nullable',
            'Paciente.Nombres'              => 'nullable',
            'Paciente.IdSexo'               => 'required|numeric|gt:0',
            'Paciente.IdPais'               => 'required|numeric|gt:0',
            'Paciente.IdDepartamento'       => 'required|numeric|gt:0',
            'Paciente.IdProvincia'          => 'required|numeric|gt:0',
            'Paciente.IdDistrito'           => 'required|numeric|gt:0',
            'Paciente.FechaNacimiento'      => 'required',
            'Paciente.Edad'                 => 'required',
            'Paciente.IdGradoInstruccion'   => 'required|numeric|gt:0',
            'Paciente.IdDocIdentidad'       => 'required|numeric|gt:0',
            'Paciente.NroDocumento'         => 'required',
            'Paciente.Direccion'            => 'required',
            'Paciente.Telefono'             => 'required',
            'Paciente.Celular'              => 'nullable',
            'Paciente.Asegurado'            => 'required',
            'Paciente.TieneSeguro'          => 'required',
            'Paciente.IdTipoSeguro'         => 'required',
            'Paciente.OtroSeguro'           => 'required',
        ];
        return $rules;
    }
}
