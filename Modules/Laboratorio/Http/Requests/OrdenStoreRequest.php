<?php

namespace Modules\Laboratorio\Http\Requests;

use App\SIGH\Models\Common\RecetaServ;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Laboratorio\Models\v1\Orden;
use App\SIGH\Models\Common\Atencion;

use function PHPUnit\Framework\isNull;

class OrdenStoreRequest extends FormRequest
{
    public function rules()
    {
        $EsExterno = $this->request->get('EsExterno');
        return [
            'IdOrdenLaboratorio'            => 'nullable',
            'TipoReferencia'                => 'required',
            'CodigoReferencia'              => 'required',
            'Fecha'                         => 'nullable',
            //Paciente
            'IdPaciente'                    => 'required',
            'EsExterno'                     => 'required',
            'ApellidosNombres'              => 'required',
            'NroHistoriaClinica'            => 'required',
            'NroDocumento'                  => 'nullable',
            'DireccionDomicilio'            => 'nullable',
            'Sexo'                          => 'required',
            'Edad'                          => 'required',
            //Diagnostico
            'IdDiagnostico'                 => 'nullable',
            'DescripcionDiagnostico'        => 'nullable',
            'CodigoCIE10'                   => 'nullable',
            //Medico Tratante
            'IdMedicoTratante'              => 'nullable',
            'DescripcionMedicoTratante'     => 'nullable',
            //
            'IdTomaMuestra'                 => 'required',
            'IdBioquimicaInmunologia'       => 'nullable',
            'IdHematologiaInmunologiaEco'   => 'nullable',
            'TriajeCOVID'                   => 'required',
            //Seguro
            'IdTipoSeguro'                  => 'required',
            'TipoSeguro'                    => 'required',
            'CodigoSeguro'                  => 'nullable',
            //Procedencia
            'IdProcedencia'                 => 'nullable',
            'DescripcionProcedencia'        => 'nullable',
            //Servicio
            'IdServicio'                    => 'required',
            'DescripcionServicio'           => 'nullable',
            'IdEmpleado'                    => 'nullable',
            'EsPrograma'                    => 'required',
            'id_atencion'                   =>  $EsExterno ? 'nullable' : 'required',
            'examenes'                      => 'required|array|min:1',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'IdOrdenLaboratorio'            => 'Orden',
            'TipoReferencia'                => 'Tipo de referencia',
            'CodigoReferencia'              => 'Código de referencia',
            'Fecha'                         => 'Fecha',
            //Paciente
            'IdPaciente'                    => 'Paciente',
            'EsExterno'                     => 'Es externo',
            'ApellidosNombres'              => 'Paciente',
            'NroHistoriaClinica'            => 'N° Historia Clínica',
            'NroDocumento'                  => 'N° Documento',
            'DireccionDomicilio'            => 'Dirección domicilio',
            'Sexo'                          => 'Sexo',
            'Edad'                          => 'Edad',
            //Diagnostico
            'IdDiagnostico'                 => 'Diagnóstico',
            'DescripcionDiagnostico'        => 'Descripción diagnóstico',
            'CodigoCIE10'                   => 'Código CIE10',
            //Medico Tratante
            'IdMedicoTratante'              => 'Médico tratante',
            'DescripcionMedicoTratante'     => 'Descripción médico tratante',
            //
            'IdTomaMuestra'                 => 'Toma de muestra',
            'IdBioquimicaInmunologia'       => 'Bioquímica e Inmunología',
            'IdHematologiaInmunologiaEco'   => 'Hematología, Inmunología y Eco',
            'TriajeCOVID'                   => 'Triaje COVID',
            //Seguro
            'IdTipoSeguro'                  => 'Tipo de seguro',
            'TipoSeguro'                    => 'Tipo de seguro',
            'CodigoSeguro'                  => 'Código de seguro',
            //Procedencia
            'IdProcedencia'                 => 'Procedencia',
            'DescripcionProcedencia'        => 'Descripción procedencia',
            //Servicio
            'IdServicio'                    => 'Servicio',
            'DescripcionServicio'           => 'Descripción servicio',
            'examenes'                      => 'Examenes',
            'IdEmpleado'                    => 'Empleado',
            'EsPrograma'                    => 'Es programa',
            'id_atencion'                   => 'Cuenta',
            'examenes'                      => 'Examenes',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateCodigoRef($validator);
            $this->validateDuplicados($validator);
            $this->validateCuenta($validator);
        });
    }

    private function validateCodigoRef($validator)
    {
        $tipoRef = $this->request->get('TipoReferencia');
        $codigoRef = $this->request->get('CodigoReferencia');
        $exits = Orden::WhereCodigoRef($codigoRef)->where('TipoReferencia', $tipoRef)->count() > 0;
        $valFmtFn = function () use ($tipoRef, $codigoRef) {
            $parts = explode('-', $codigoRef, 2);
            if (count($parts) != 2) return false;
            $serie = $parts[0];
            $correlativo = $parts[1];
            if ($tipoRef == 'N° Boleta' && (is_numeric($serie) && !is_numeric($correlativo))) return false;
            return is_numeric($correlativo);
        };
        $fmtIsVal = $valFmtFn();
        if ($tipoRef == 'N° Boleta') {

            if ($exits) $validator->errors()->add('CodigoReferencia', 'N° Boleta ya registrada');
            if (!$fmtIsVal && $validator->errors()->add('CodigoReferencia', 'Formato de N° Boleta no válido')) return;
            $boleta = CajaComprobantePago::WhereSerieCorrelativo($codigoRef)->first();
            if (!$boleta) $validator->errors()->add('CodigoReferencia', 'Boleta no encontrado en caja');
            if ($boleta && !$boleta->EsValido) $validator->errors()->add('CodigoReferencia', 'Boleta no válida');
        } else if ($tipoRef == 'N° Receta') {

            if ($exits) $validator->errors()->add('CodigoReferencia', 'N° Receta ya registrada');
            if (!$fmtIsVal) $validator->errors()->add('CodigoReferencia', 'Formato de N° Receta no válido');
        } else if ($tipoRef == 'N° Referencia') {

            if (!$fmtIsVal) $validator->errors()->add('CodigoReferencia', 'Formato de N° Referencia no válido');
        } else if ($tipoRef == 'N° Orden') {

            if (!ctype_digit($codigoRef) && $validator->errors()->add('CodigoReferencia', 'Formato de N° Orden no válido')) return;
            $receta = RecetaServ::firstWhere('idReceta', $codigoRef);
            if (!$receta) $validator->errors()->add('CodigoReferencia', 'Receta no encontrada');
        } else if ($tipoRef == 'Otros') {

            if (!$fmtIsVal) $validator->errors()->add('CodigoReferencia', 'Formato de Otros no válido');
        } else {
            $validator->errors()->add('TipoReferencia', 'Tipo de referencia no válido');
        }
    }

    private function validateDuplicados($validator)
    {
        $IdCuenta = $this->id_atencion;
        $Examenes = $this->examenes;
        if (isNull($IdCuenta)) return;
        $IdsExamenes = array_column($Examenes, 'IdExamenPlantilla');
        $orden = Orden::where('id_atencion', $IdCuenta)
            ->with(['examenes' => function ($query) use ($IdsExamenes) {
                $query->whereIn('clave_e', $IdsExamenes);
            }])->first();

        $noEsValido = $orden && $orden->examenes->count() == count($Examenes) && !$this->EsNueva;
        if (!$noEsValido) return;
        $IdsExams = $orden->examenes->pluck('clave_e')->toArray();
        $diff = array_diff($IdsExamenes, $IdsExams);
        if (!empty($diff)) return;
        $validator->errors()->add('id_atencion', 'Ya existe una orden de laboratorio con esta cuenta que contiene los mismos examenes, confirme "REGISTRAR NUEVA ORDEN" si desea continuar');
        return;
    }

    private function validateCuenta($validator)
    {
        $CuentaId = $this->id_atencion;
        if (trim($CuentaId) == '') return;
        $cuenta = Atencion::where('IdCuentaAtencion', $CuentaId)->first();
        if (!$cuenta && $validator->errors()->add('id_atencion', 'La cuenta no existe')) return;
        if ($this->IdPaciente > 0 && $cuenta->IdPaciente != $this->IdPaciente) {
            $validator->errors()->add('id_atencion', 'La cuenta no pertenece al paciente');
            return;
        }
    }
}
