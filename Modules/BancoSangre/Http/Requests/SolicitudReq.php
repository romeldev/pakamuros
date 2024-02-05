<?php

namespace Modules\BancoSangre\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Modules\BancoSangre\Models\TiposDonante;

class SolicitudReq extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'PostulanteId'              => 'required',
            'FechaSolicitud'            => 'required',
            'HoraSolicitud'             => 'required',
            'TipoDonanteId'             => 'required',
            'CodigoPostulante'          => 'nullable',
            'CodigoDonante'             => 'nullable',
            'EstadoExamenFisicoId'      => 'nullable',
            'ObserExamenFisicoId'       => 'nullable',
            'PrecalificacionId'         => 'nullable',
            'CalificaDonanteId'         => 'nullable',
            'EspecialistaExtrevId'      => 'nullable',
            'EspecialistaValidadorId'   => 'nullable',
            'IdPacienteGalenhos'        => 'nullable',
            'Diferido'                  => 'required',
            'MotivoDiferido'            => $this->Diferido ? 'required' : 'nullable',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->TipoDonanteId) {
                $tipoDonante = TiposDonante::find($this->TipoDonanteId);
                if ($tipoDonante->req_paciente && !$this->IdPacienteGalenhos) {
                    $validator->errors()->add('IdPacienteGalenhos', 'El paciente es requerido');
                }
            }
            if ($this->Diferido && !$this->MotivoDiferido) {
                $validator->errors()->add('MotivoDiferido', 'El motivo es requerido');
            }
        });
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

    public function attributes()
    {
        return [
            'tipodonante_id' => 'Tipo de donante',
            'postulante.ApellidoPaterno' => 'Apellido Paterno',
            'postulante.edad' => 'Edad postulante',
            'postulante.telefono' => 'Telefono postulante',
            'postulante.IdDocIdentidad' => 'Tipo de documento',
            'postulante.NroDocumento' => 'Numero de documento',
            'postulante.IdTipoSexo' => 'Sexo',
            'postulante.IdEstadoCivil' => 'Estado civil',
            'postulante.IdTipoOcupacion' => 'Ocupacion',
            'postulante.IdPaisDomicilio' => 'Pais de domicilio',
            'postulante.IdDepartamentoDomicilio' => 'Departamento de domicilio',
            'postulante.IdProvinciaDomicilio' => 'Provincia de domicilio',
            'postulante.IdDistritoDomicilio' => 'Distrito de domicilio',
            'postulante.IdCentroPobladoDomicilio' => 'Centro poblado de domicilio',
            'postulante.DireccionDomicilio' => 'Direccion de domicilio',
            'postulante.IdEtnia' => 'Etnia',
        ];
    }
}
