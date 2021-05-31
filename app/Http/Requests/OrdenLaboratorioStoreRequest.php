<?php

namespace App\Http\Requests;

use App\User;
use Illuminate\Foundation\Http\FormRequest;

class OrdenLaboratorioStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $IdEmpleado = $this->request->get('IdEmpleado');
        User::Validar($IdEmpleado);
        return [
            'IdOrdenLaboratorio' => ['nullable'],
            'TipoReferencia' => ['nullable'],
            'CodigoReferencia' => ['nullable'],
            'Fecha' => ['nullable'],
            //Paciente
            'IdPaciente' => ['required'],
            'EsExterno' => ['required'],
            'ApellidosNombres' => ['required'],
            'NroHistoriaClinica' => ['required'],
            'NroDocumento' => ['nullable'],
            'DireccionDomicilio' => ['nullable'],
            'Sexo' => ['required'],
            'Edad' => ['required'],
            //Diagnostico
            'IdDiagnostico' => ['nullable'],
            'DescripcionDiagnostico' => ['nullable'],
            'CodigoCIE10' => ['nullable'],
            //Medico Tratante
            'IdMedicoTratante' => ['nullable'],
            'DescripcionMedicoTratante' => ['nullable'],
            //
            'IdTomaMuestra' => ['required'],
            'IdBioquimicaInmunologia' => ['nullable'],
            'IdHematologiaInmunologiaEco' => ['nullable'],
            'TriajeCOVID' => ['required'],
            //Seguro
            'IdTipoSeguro' => ['required'],
            'TipoSeguro' => ['required'],
            'CodigoSeguro' => ['nullable'],
            //Procedencia
            'IdProcedencia' => ['nullable'],
            'DescripcionProcedencia' => ['nullable'],
            //Servicio
            'IdServicio' => ['required'],
            'DescripcionServicio' => ['nullable'],
            'examenes' => ['required'],
            'IdEmpleado' => ['nullable'],
            'EsPrograma' => ['required'],
        ];
    }


    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'IdPaciente.required' => "Debe de ingresar el paciente",
            'IdServicio.required' => "Debe de seleccionar el servicio",
            'IdTomaMuestra.required' => "Debe de seleccionar el personal que toma/recibe la muestra",
        ];
    }
}
