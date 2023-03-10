<?php

namespace Modules\Hospitalizacion\Http\Controllers\Reportes;

use App\Exports\CommonExport;
use App\Helpers\PeriodoHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Emer\IngresosResource;
use App\Models\Admision\TipoAlta;
use App\Models\Atencion;
use App\Models\FuenteFinanciamiento;
use App\Models\TipoFinanciamiento;
use App\Models\TipoServicio;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IngresosController extends Controller
{
    public function filter(Request $request)
    {
        $data['tipos_servicio'] = TipoServicio::DisplaySelect();
        $data['fuentes_finan'] = FuenteFinanciamiento::whereHas('Atenciones')->DisplaySelect();
        $data['tipos_alta'] = TipoAlta::DisplaySelect();
        $data['admisionistas'] = User::Orderby('ApellidoPaterno')->Orderby('ApellidoMaterno')
            ->CanBarItem(['AdmisionConsultorioEmerg', 'AdmisionHospitalizacion', 'AdmisionCE'])->DisplaySelect();
        return  $data;
    }
    public function records(Request $request)
    {
        $periodo = (new PeriodoHelper($request->all()))->getPeriod('Y-m-d H:i:s');
        $dataQ = $this->getRecords($periodo, $request);
        //dd($dataQ->toSql());
        return IngresosResource::collection($dataQ->paginate($request->per_page));
    }
    public function download(Request $request, string $type)
    {
        ini_set("pcre.backtrack_limit", "9999999");
        $periodo = (new PeriodoHelper($request->all()))->getPeriod('Y-m-d H:i:s');
        $dataQ = $this->getRecords($periodo, $request);
        $resources['records'] = IngresosResource::collection($dataQ->get())->toArray($request);
        $resources['headers'] = $this->headersExcel();

        return (new CommonExport)->resources($resources)->download('Ingresos' . Carbon::now() . '.xlsx');
    }
    private function getRecords($periodo, $request)
    {
        $select = "Atenciones.*, AUD.FechaHora as fecha_reg, EMP.ApellidoPaterno + ' ' + EMP.ApellidoMaterno + ' '+ EMP.Nombres AS empleado_text";
        $select .= ",MEDEMP.ApellidoPaterno + ' ' + MEDEMP.ApellidoMaterno + ' '+ MEDEMP.Nombres AS medico_text";
        $select .= ",FF.Descripcion as  FFText,SEGSIS.descTipoSeguro, ORIG.Descripcion  AS origenText";
        $select .= ",FCAEST.Descripcion AS FCAESTText, FCAEST.IdEstado as FCAESTIdEstado";
        $select .= ",TiposAlta.Descripcion AS TiposAltaText";
        $select .= ",TiposServicio.Descripcion AS TipoServicioText";
        $select .= ",TiposServicio.Color AS TipoServicioColor";
        $select .= ",Servicios.Nombre AS ServicioText";
        $select .= ",PAC.ApellidoPaterno, PAC.ApellidoMaterno, PAC.PrimerNombre, PAC.SegundoNombre";
        $select .= ",PAC.NroHistoriaClinica";
        $select .= ",PAC.FechaNacimiento";
        $data = DB::connection('sqlsrv_sigh')->table('Atenciones')->selectRaw($select)
            ->LeftJoin('Medicos', 'Atenciones.IdMedicoIngreso', '=', 'Medicos.IdMedico')
            ->leftJoin('Empleados as MEDEMP', 'Medicos.IdEmpleado', '=', 'MEDEMP.IDEmpleado')
            ->LeftJoin('Pacientes AS PAC', 'Atenciones.IdPaciente', '=', 'PAC.IdPaciente')
            ->LeftJoin('Servicios', 'Atenciones.IdServicioIngreso', '=', 'Servicios.IdServicio')
            ->LeftJoin('TiposAlta', 'Atenciones.IdTipoAlta', '=', 'TiposAlta.IdTipoAlta')
            ->LeftJoin('FacturacionCuentasAtencion as FCA', 'Atenciones.IdAtencion', '=', 'FCA.IdCuentaAtencion')
            ->LeftJoin('EstadosCuenta as FCAEST', 'FCA.IdEstado', '=', 'FCAEST.IdEstado')
            ->LeftJoin('TiposServicio', 'Atenciones.IdTipoServicio', '=', 'TiposServicio.IdTipoServicio')
            ->LeftJoin('Empleados as EMP',  'FCA.IdUsuarioCrea', '=', 'EMP.IDEmpleado')
            ->LeftJoin('FuentesFinanciamiento as FF', 'Atenciones.idFuenteFinanciamiento', 'FF.IdFuenteFinanciamiento')
            ->LeftJoin('AtencionesDatosAdicionales as ADIC', 'Atenciones.IdAtencion', 'ADIC.idAtencion')
            ->LeftJoin('SeguroSis as SEGSIS', 'ADIC.IdSiaSis', 'SEGSIS.idNumReg')
            ->LeftJoin('TiposOrigenAtencion as ORIG', 'Atenciones.IdOrigenAtencion', 'ORIG.IdOrigenAtencion')
            ->LeftJoin('Auditoria as AUD', function ($join) use ($request) {
                $join->on('AUD.Tabla', DB::raw("'Atenciones'"))
                    ->on('AUD.Accion', DB::raw("'A'"))
                    ->on('AUD.IdRegistro', 'Atenciones.IdAtencion');
            })
            ->OrderBy('Atenciones.IdAtencion', 'desc');
        if ($request->tipo_periodo == 'fecha_admision') {
            $data = $data->whereRaw("CONVERT(DATETIME, CONCAT( CONVERT(varchar, Atenciones.FechaIngreso, 23),' ',Atenciones.HoraIngreso collate Modern_Spanish_CI_AS),102)
            BETWEEN {ts'$periodo->start'} AND {ts'$periodo->end'}");;
        } else {
            $data = $data->whereRaw("AUD.FechaHora BETWEEN {ts'$periodo->start'} AND {ts'$periodo->end'}");
        }

        isset($request->admisionista_id) && $data->where('FCA.IdUsuarioCrea', $request->admisionista_id);
        isset($request->fuente_finan_id) && $data->where('Atenciones.idFuenteFinanciamiento', $request->fuente_finan_id);
        isset($request->paciente_id) && $data->where('Atenciones.IdPaciente', $request->paciente_id);
        isset($request->tipo_servicio_id) && $data->where('Atenciones.IdTipoServicio', $request->tipo_servicio_id);
        isset($request->tipo_alta_id) && $data->where('Atenciones.IdTipoAlta', $request->tipo_alta_id);


        return $data;
    }

    private  function headersExcel(): array
    {
        return [
            ['text' => "N° Cuenta", 'value' => "IdAtencion"],
            ['text' => "Paciente", 'value' => "PacienteFullName"],
            ['text' => "H.C.", 'value' => "hc"],
            ['text' => "Origen", 'value' => "origenText"],
            ['text' => "F. Ingreso", 'value' => "FechaIngreso"],
            ['text' => "S. Ingreso", 'value' => "ServicioIngresoText"],
            ['text' => "MedicoIngreso", 'value' => "MedicoIngresoText"],
            ['text' => "", 'value' => "TipoServicioText"],
            ['text' => "F. Egreso", 'value' => "FechaEgreso"],
            ['text' => "Alta", 'value' => "tipoAlta"],
            ['text' => "Plan", 'value' => "FuenteFinanciamiento"],
            ['text' => "DescripcionSis", 'value' => "DescripcionSis"],
            ['text' => "Estado Cuenta", 'value' => "Estado"],
            ['text' => "Usuario Registro", 'value' => "empleado_text"],
            ['text' => "Fecha Registro", 'value' => "FechaCreacion"],
            ['text' => "", 'value' => "actions"],
        ];
    }
}
