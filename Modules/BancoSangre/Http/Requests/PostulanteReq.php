<?php

namespace Modules\BancoSangre\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostulanteReq extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $per_cond =  $this->IdPaisDomicilio == 166 ? 'required|numeric' : 'nullable';
        return [
            'id'                       => 'nullable',
            'IdDocIdentidad'           => 'required',
            // 'postulante_id'            => 'required',
            'Edad'                     => 'required',
            'ApellidoPaterno'          => 'required',
            'ApellidoMaterno'          => 'required',
            'Nombres'                  => 'required',
            'Email'                    => 'nullable|email',
            'FechaNacimiento'          => 'required',
            'NroDocumento'             => 'required',
            'Telefono'                 => 'required',
            'IdTipoSexo'               => 'required',
            // 'IdProcendencia'           => 'required',
            'IdEstadoCivil'            => 'required',
            'IdTipoOcupacion'          => 'required',
            'IdPaisDomicilio'          => 'nullable',
            'IdDepartamentoDomicilio'  => $per_cond,
            'IdProvinciaDomicilio'     => $per_cond,
            'IdDistritoDomicilio'      => $per_cond,
            'IdCentroPobladoDomicilio' => $per_cond,
            'DireccionDomicilio'       => 'required',
            'IdEtnia'                  => 'required',
            'Otros'                    => 'nullable',
            'Viajes'                   => 'array',
        ];
    }

    public function attributes()
    {
        return [
            'IdDocIdentidad'            => 'Tipo Documento',
            'postulante_id'             => 'Postulante',
            'IdTipoSexo'                => 'Sexo',
            'IdProcendencia'            => 'Procedencia',
            'IdEstadoCivil'             => 'Estado Civil',
            'IdTipoOcupacion'           => 'Ocupacion',
            'IdPaisDomicilio'           => 'Pais',
            'IdDepartamentoDomicilio'   => 'Departamento',
            'IdProvinciaDomicilio'      => 'Provincia',
            'IdDistritoDomicilio'       => 'Distrito',
            'IdCentroPobladoDomicilio'  => 'Centro Poblado',
            'IdEtnia'                   => 'Etnia',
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
