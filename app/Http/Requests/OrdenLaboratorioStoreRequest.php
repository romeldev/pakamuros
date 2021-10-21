<?php

namespace App\Http\Requests;

use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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
        /**Verificacion de comprobante*/
        $tipo_ref = $this->request->get('TipoReferencia');
        Validator::extend('checkedformatocodref', function ($attribute, $value, $parameters, $validator) {
            $all_values = explode("-", $value);
            return count($all_values) == 2;
        });
        Validator::extend('checkedcodref', function ($attribute, $value, $parameters, $validator) {
            $all_values = explode("-", $value);
            $serie   = "X666";
            $nro_doc = "66666666";
            if (count($all_values) == 2) {
                $serie   = $all_values[0];
                $nro_doc = $all_values[1];
            }
            $values = DB::connection("sqlsrv_sigh")->select("EXEC CajaComprobantePagoServiciosPorNroSerieNroDocumentoConexion ?,?", [$serie, $nro_doc]);
            return count($values) > 0;
        });
        return [
            'IdOrdenLaboratorio' => ['nullable'],
            'TipoReferencia' => ['required'],
            'CodigoReferencia' => $tipo_ref == 'N° Boleta' ? "required|unique:OrdenesLaboratorio|checkedformatocodref:CodigoReferencia,CodigoReferencia|checkedcodref:CodigoReferencia,CodigoReferencia" : 'required',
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
        $tipo_ref = $this->request->get('TipoReferencia');
        return [
            'TipoReferencia.required'   => "Debe de selecionar el tipo de referencia",
            'CodigoReferencia.unique' => "Esta boleta ya ah sido registrada",
            'CodigoReferencia.required' => $tipo_ref == 'N° Boleta' ? "Debe ingresar la serie-correlativo":"Debe ingresar el N° de receta",
            'CodigoReferencia.checkedformatocodref' => "Formato debe ser SERIE-CORRELATIVO Ejemplo:'B002-000004123'",
            'CodigoReferencia.checkedcodref' => "El codigo de referencia no ah sido registrado en caja",
            'IdPaciente.required' => "Debe de ingresar el paciente",
            'IdServicio.required' => "Debe de seleccionar el servicio",
            'IdTomaMuestra.required' => "Debe de seleccionar el personal que toma/recibe la muestra",
        ];
    }
}
