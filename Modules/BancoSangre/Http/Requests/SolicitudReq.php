<?php

namespace Modules\BancoSangre\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolicitudReq extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $postulante = $this->request->get('postulante');
        $is_per = needle($postulante)->IdPaisDomicilio == 166;
        $per_cond = $is_per ? 'required|numeric' : 'nullable';
        return [
            "fechaSolicitud" => "required|date",
            "codigoPostulante" => "integer|nullable",
            "tipodonante_id" => "required",
            "id_pacienteGalenhos" => "nullable",
            "postulante.ApellidoPaterno" => 'required',
            "postulante.ApellidoMaterno" => 'required',
            "postulante.Nombres" => 'required',
            "postulante.FechaNacimiento" => 'required',
            "postulante.IdDocIdentidad" => 'required|numeric',
            "postulante.NroDocumento" => 'required|numeric',
            "postulante.Telefono" => 'required|numeric',
            "postulante.IdTipoSexo" => 'required|numeric',
            "postulante.IdProcedencia" => 'required|numeric',
            "postulante.IdGradoInstruccion" => 'required|numeric',
            "postulante.IdEstadoCivil" => 'required|numeric',
            "postulante.IdTipoOcupacion" => 'required|numeric',
            "postulante.IdPaisDomicilio" => 'required|numeric',
            "postulante.IdDepartamentoDomicilio" => $per_cond,
            "postulante.IdProvinciaDomicilio" => $per_cond,
            "postulante.IdDistritoDomicilio" => $per_cond,
            "postulante.IdCentroPobladoDomicilio" => $per_cond,
            "postulante.DireccionDomicilio" => 'required',
            "postulante.IdEtnia" => 'required|numeric',
            "postulante.GrupoSanguineo" => 'nullable',
            "postulante.FactorRh" => 'nullable',
            "postulante.telefono" => 'required|numeric',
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

    public function attributes()
    {
        return [
            'postulante.ApellidoPaterno' => 'Apellido Paterno',
            'postulante.edad' => 'Edad postulante',
            'postulante.telefono' => 'Telefono postulante',
        ];
    }
}
