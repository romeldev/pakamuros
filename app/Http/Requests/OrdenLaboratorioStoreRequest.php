<?php

namespace App\Http\Requests;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\RecetaServ;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Laboratorio\Models\v1\Orden;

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
        $EsExterno = $this->request->get('EsExterno');
        User::Validar($IdEmpleado);
        /**Verificacion de comprobante*/
        $tipo_ref = $this->request->get('TipoReferencia');
        Validator::extend('checkedformatocodref', function ($attribute, $value, $parameters, $validator) use ($tipo_ref) {
            $all_values = explode("-", $value);
            $serie         = "X666";
            $correlativo   = "0000";
            if (count($all_values) == 2) {
                $serie       = $all_values[0];
                $correlativo = $all_values[1];
                if (!is_numeric($correlativo)) {
                    return false;
                }
            }
            if ($tipo_ref == "N° Receta" && !is_numeric($serie)) {
                return false;
            }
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

        $ref_val = 'nullable';
        $base = 'required|unique:OrdenesLaboratorio,CodigoReferencia,NULL,IdOrdenLaboratorio,TipoReferencia,';
        if ($tipo_ref != null) {
            switch ($tipo_ref) {
                case 'N° Boleta':
                    $ref_val = $base . '"N° Boleta"|checkedformatocodref:CodigoReferencia|checkedcodref:CodigoReferencia';
                    break;
                case 'N° Receta':
                    $ref_val = $base . '"N° Receta"|checkedformatocodref:CodigoReferencia';
                    break;
                case 'N° Orden':
                    $ref_val = "required";
                    break;
                default:
                    $ref_val = 'required|checkedformatocodref:CodigoReferencia';
                    break;
            }
        }
        return [
            'IdOrdenLaboratorio' => ['nullable'],
            'TipoReferencia' => ['required'],
            'CodigoReferencia' => $ref_val,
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
            'id_atencion' =>  $EsExterno ? ['nullable'] : ['required'],
        ];
    }

    public function withValidator($validator)
    {
        if (!$validator->fails()) {
            $validator->after(function ($validator) {
                $this->validateDuplicados($validator);
                $this->validateCuenta($validator);
                $this->validateReferencia($validator);
            });
        }
    }

    private function validateDuplicados($validator)
    {
        $IdCuenta = $this->id_atencion;
        $Examenes = $this->examenes;
        $IdsExamenes = array_column($Examenes, 'IdExamenPlantilla');
        $orden = Orden::where('id_atencion', $IdCuenta)
            ->with(['examenes' => function ($query) use ($IdsExamenes) {
                $query->whereIn('clave_e', $IdsExamenes);
            }])->first();
        if ($orden && $orden->examenes->count() == count($Examenes) && !$this->EsNueva) {
            $IdsExams = $orden->examenes->pluck('clave_e')->toArray();
            $diff = array_diff($IdsExamenes, $IdsExams);
            if (empty($diff)) {
                $validator->errors()->add('id_atencion', 'Ya existe una orden de laboratorio con esta cuenta que contiene los mismos examenes, confirme "REGISTRAR NUEVA ORDEN" si desea continuar');
                return;
            }
        }
    }

    private function validateCuenta($validator)
    {
        $CuentaId = $this->id_atencion;
        if ($CuentaId > 0) {
            $cuenta = Atencion::where('IdCuentaAtencion', $CuentaId)->first();
            if (!$cuenta) {
                $validator->errors()->add('id_atencion', 'La cuenta no existe');
                return;
            }
            if ($this->IdPaciente > 0 && $cuenta->IdPaciente != $this->IdPaciente) {
                $validator->errors()->add('id_atencion', 'La cuenta no pertenece al paciente');
                return;
            }
        }
    }

    private function validateReferencia($validator)
    {
        $tipo = $this->TipoReferencia;
        $codigo = $this->CodigoReferencia;
        //unique
        if ($tipo == 'N° Orden') {
            if (!ctype_digit($codigo)) {
                $validator->errors()->add('CodigoReferencia', 'formato N° Orden incorrecto');
                return;
            }
            $exits = RecetaServ::firstWhere('idReceta', $codigo);
            if (!$exits) {
                $validator->errors()->add('CodigoReferencia', 'N° Orden no existe');
                return;
            }
        }
        // $unique = Orden::where('TipoReferencia', $tipo)
        //     ->where('CodigoReferencia', $codigo)
        //     ->whereNotNull('CodigoReferencia')
        //     ->first();
        // if ($unique) {
        //     $validator->errors()->add('CodigoReferencia', 'Esta referencia ya ah sido registrada');
        //     return;
        // }
        // $validateFmt = function ($codigo){
        //     return count(explode("-", $codigo)) == 2;
        // };
        // if ($tipo == 'N° Boleta') {
        //     if (!$validateFmt($codigo)) {
        //         $validator->errors()->add('CodigoReferencia', 'Formato debe ser SERIE-CORRELATIVO Ejemplo:"B002-000666"');
        //         return;
        //     }
        //     $values = explode("-", $codigo);
        //     $comprobante = CajaComprobantePago::where('NroSerie', $values[0])
        //         ->where('NroDocumento', $values[1])
        //         ->first();
        //     if (!$comprobante) {
        //         $validator->errors()->add('CodigoReferencia', 'Comprobante no registrado en caja');
        //         return;
        //     }

        // }
    }

    public function attributes()
    {
        return [
            'id_atencion' => 'N° Cuenta',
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
        $req_mssg = "";
        $frmt_mssg = "";
        $unique_mssg = "";
        switch ($tipo_ref) {
            case 'N° Boleta':
                $req_mssg = "Debe ingresar la serie-correlativo de la boleta";
                $frmt_mssg = "Formato debe ser SERIE-CORRELATIVO Ejemplo:'B002-00000666'";
                $unique_mssg = "Esta boleta ya ah sido registrada";
                break;
            case 'N° Receta':
                $req_mssg = "Debe ingresar la serie-correlativo de la receta";
                $frmt_mssg = "Formato DE RECETA debe ser SERIE-CORRELATIVO Ejemplo:'001-666'";
                $unique_mssg = "Esta receta ya ah sido registrada";
                break;
            case 'N° Orden':
                $req_mssg = "Debe ingresar N° Orden";
                $frmt_mssg = "formato N° Orden incorrecto";
                $unique_mssg = "Este N° Orden ya ah sido registrado";
                break;
            default:
                $req_mssg = "Debe ingresar TipoSolicitud(3 PRIMERAS LETRAS)-DNIPACIENTE, Ejemp: 'SOLICITUD DE EXAMEN' => 'SOL-12345678'";
                $frmt_mssg = "Formato debe ser TIPOSOLICITUD-DNIPACIENTE Ejemplo:'SOL-12345678'";
                break;
        }
        return [
            'TipoReferencia.required'   => "Debe de selecionar el tipo de referencia",
            'CodigoReferencia.unique' => $unique_mssg,
            'CodigoReferencia.required' => $req_mssg,
            'CodigoReferencia.checkedformatocodref' => $frmt_mssg,
            'CodigoReferencia.checkedcodref' => "El codigo de referencia no ah sido registrado en caja",
            'IdPaciente.required' => "Debe de ingresar el paciente",
            'IdServicio.required' => "Debe de seleccionar el servicio",
            'IdTomaMuestra.required' => "Debe de seleccionar el personal que toma/recibe la muestra",
        ];
    }
}
