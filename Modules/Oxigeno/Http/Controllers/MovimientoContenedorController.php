<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Classes\MPDFClass;
use App\Exports\Oxigeno\MovimientosContendores;
use App\Http\Controllers\Controller;
use App\Http\Requests\Oxigeno\MovContRequest;
use App\Models\Oxigeno\MovimientoContenedor;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MovimientoContenedorController extends Controller
{
    const nElementosPagina = 10;
    const idServAlmacenOxigeno = "1276";
    public function index(Request $request)
    {
        $pageSize = $request->pageSize ?? self::nElementosPagina;
        $search = (object) $request->all();
        $tipo = $search->tipo;
        $param = $search->param;
        $estadoBusSelec = $search->estadoBusSelec;
        $estadoQuery = $estadoBusSelec == 0 ? " " : " and v_pres.id_estado = '$estadoBusSelec'";
        $rawQuery = "1 = 1";

        if (strlen($param) > 0) {
            $rawQuery = "$tipo = $param";
            if ($tipo === "ape_nom") {
                $rawQuery = "upper(razon_social) like upper('%' +'" . $param . "' + '%')";
            }
            if ($tipo === 'emp_reg') {
                $rawQuery = "upper(emp_reg.ApellidoPaterno + ' ' + emp_reg.ApellidoMaterno + ' '
                + COALESCE(emp_reg.Nombres,'')) like upper('%' +'" . $param . "' + '%')";
            }
        }
        $rawQuery = $rawQuery . $estadoQuery;

        $data = MovimientoContenedor::selectRaw(
            "ox_movimientos_contenedor.*, mot.nombre AS motivo,
            serv_o.Nombre as servicio_origen, serv_d.Nombre as servicio_destino," .
                User::query_select_complete_name('emp_reg', 'emp_reg') . ',' .
                User::query_select_complete_name('emp_transp', 'emp_transp') . ',' .
                User::query_select_complete_name('emp_rec', 'emp_rec')
        )
            ->leftJoin(DB::raw('SIGH.dbo.Pacientes AS pac'), 'ox_movimientos_contenedor.id_paciente', 'pac.IdPaciente')
            ->leftJoin(DB::raw('SIGH.dbo.Empleados AS emp_reg'), 'ox_movimientos_contenedor.id_empleado_registra', 'emp_reg.IdEmpleado')
            ->leftJoin(DB::raw('SIGH.dbo.Empleados AS emp_transp'), 'ox_movimientos_contenedor.id_empleado_transporta', 'emp_transp.IdEmpleado')
            ->leftJoin(DB::raw('SIGH.dbo.Empleados AS emp_rec'), 'ox_movimientos_contenedor.id_empleado_recepciona', 'emp_rec.IdEmpleado')
            ->join(DB::raw('SIGH.dbo.Servicios AS serv_o'), 'ox_movimientos_contenedor.id_servicio_origen', 'serv_o.IdServicio')
            ->join(DB::raw('SIGH.dbo.Servicios AS serv_d'), 'ox_movimientos_contenedor.id_servicio_destino', 'serv_d.IdServicio')
            ->join('ox_motivos_movimiento_contenedor AS mot', 'ox_movimientos_contenedor.id_motivo', 'mot.id')
            ->whereRaw($rawQuery)
            ->orderBy('ox_movimientos_contenedor.id', 'desc')
            ->paginate($pageSize);
        return ['status' => 200, 'resultado' => $data];
    }

    public function store(MovContRequest $request)
    {
        $last_mov = DB::table('ox_movimientos_contenedor')->orderBy('id', 'desc')->first();
        try {
            DB::beginTransaction();
            $movimiento = MovimientoContenedor::registrar($request);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
    public function movimientoFormFilters()
    {
        $motivos = DB::table('ox_motivos_movimiento_contenedor')->get();
        $servicios = DB::connection('sqlsrv_sigh')->table('Servicios')->selectRaw("IdServicio,Nombre")->orderBy('Nombre')->get();
        $dependencias = collect(DB::connection("sqlsrv_sigh")->select("EXEC FarmAlmacenesDevuelveListaDependenciasExternas"));
        $contenedores = DB::table('ox_contenedor')
            ->select(
                'ox_contenedor.id',
                'id_tipo_contenedor',
                'id_servicio_actual',
                'disponibilidad',
                'ubicacion_actual',
                'capacidad',
                'serie',
                'n_iden_propietario',
                'nom_propietario',
                'tc.descripcion as tipo',
                DB::raw("serie +'-' + tc.descripcion AS text")
            )
            ->join('ox_tipo_contenedor as tc', 'id_tipo_contenedor', 'tc.id')
            ->whereRaw("ox_contenedor.estado = 1 AND n_iden_propietario = '20230089630' AND ox_contenedor.id_tipo_contenedor IN (1)")
            ->get()->transform(function ($item) {
                return [
                    'id'                 => $item->id,
                    'id_tipo_contenedor' => $item->id_tipo_contenedor,
                    'id_servicio_actual' => $item->id_servicio_actual,
                    'disponibilidad'     => $item->disponibilidad,
                    'capacidad'          => $item->capacidad,
                    'serie'              => $item->serie,
                    'n_iden_propietario' => $item->n_iden_propietario,
                    'nom_propietario'    => $item->nom_propietario,
                    'ubicacion_actual'   => $item->ubicacion_actual,
                    'tipo'               => $item->tipo,
                    'text'               => $item->serie . "-" . $item->tipo,
                ];
            });
        $empleados = DB::connection('sqlsrv_sigh')->table('Empleados')->selectRaw("IdEmpleado,ApellidoPaterno+' '+ApellidoMaterno+' '+Nombres as text")->get();
        return compact('motivos', 'servicios', 'contenedores', 'dependencias', 'empleados');
    }
    public function servicioAlctualContenedor(Request $request)
    {
        $id_contenedor = $request->id_contenedor;
        $current_location =  DB::table('ox_contenedor')->where('id', '=', $id_contenedor)
            ->orderBy('id', 'desc')->pluck('id_servicio_actual')->first();
        $current_location = $current_location ?? self::idServAlmacenOxigeno;
        return compact('current_location');
    }
    public function recepcionar(Request $request)
    {
        $id_mov          = $request->id;
        $id_emp          = $request->id_empleado_registra;
        $id_contenedores = $request->id_contenedores;
        DB::table('ox_movimiento_contenedor_contenedor')
            ->where('movimiento_contenedor_id', $id_mov)
            ->whereIn('contenedor_id', $id_contenedores)
            ->update([
                'recepcionado' => true
            ]);
        DB::table('ox_movimientos_contenedor')
            ->where('id', $id_mov)
            ->update([
                'id_empleado_recepciona' => $id_emp
            ]);
        return ['status' => 200, 'message' => 'Recepción registrada'];
    }
    public function report(Request $request)
    {
        $searchParam = $request->all();
        $start_date = $searchParam['fecha_inicial'];
        $end_date = $searchParam['fecha_final'];
        $formato_doc = $searchParam['formato'];
        unset($searchParam['formato']);
        $movimientos = MovimientoContenedor::selectRaw(
            "ox_movimientos_contenedor.*, mot.nombre AS motivo,
            serv_o.Nombre as servicio_origen, serv_d.Nombre as servicio_destino," .
                User::query_select_complete_name('emp_reg', 'emp_reg') . ',' .
                User::query_select_complete_name('emp_transp', 'emp_transp') . ',' .
                User::query_select_complete_name('emp_rec', 'emp_rec')
        )
            ->leftJoin(DB::raw('SIGH.dbo.Pacientes AS pac'), 'ox_movimientos_contenedor.id_paciente', 'pac.IdPaciente')
            ->leftJoin(DB::raw('SIGH.dbo.Empleados AS emp_reg'), 'ox_movimientos_contenedor.id_empleado_registra', 'emp_reg.IdEmpleado')
            ->leftJoin(DB::raw('SIGH.dbo.Empleados AS emp_transp'), 'ox_movimientos_contenedor.id_empleado_transporta', 'emp_transp.IdEmpleado')
            ->leftJoin(DB::raw('SIGH.dbo.Empleados AS emp_rec'), 'ox_movimientos_contenedor.id_empleado_recepciona', 'emp_rec.IdEmpleado')
            ->join(DB::raw('SIGH.dbo.Servicios AS serv_o'), 'ox_movimientos_contenedor.id_servicio_origen', 'serv_o.IdServicio')
            ->join(DB::raw('SIGH.dbo.Servicios AS serv_d'), 'ox_movimientos_contenedor.id_servicio_destino', 'serv_d.IdServicio')
            ->join('ox_motivos_movimiento_contenedor AS mot', 'ox_movimientos_contenedor.id_motivo', 'mot.id')
            ->whereBetween('fecha_traslado', [$start_date, $end_date])
            ->Where(function ($query) use ($searchParam) {
                foreach (array_keys($searchParam) as $column) {
                    if ($searchParam[$column] !== null && !strtotime($searchParam[$column])) {
                        $value     = $searchParam[$column];
                        $condition = is_numeric($value) ? '=' : 'like';
                        $value     = is_numeric($value) ? $value : "%{$value}%";
                        $query->where($column, $condition, $value);
                    }
                }
            })
            ->orderBy('fecha_traslado', 'desc')
            ->get();
        if ($formato_doc === 'pdf') {
            $movimientos = collect($movimientos->toArray());
            $resultado = $movimientos->groupBy(['fecha_traslado', 'motivo']);
            $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
            $pdf = new MPDFClass(
                [
                    'margin_top'   => 25,
                    'margin_bottom' => 20,
                    'margin_header'        => 5,
                    'margin_footer'        => 5,
                ]
            );
            $title = "REPORTE MOVIMIENTO CONTENEDORES";
            $pdf->loadHeaderView('pdf.oxigeno.headerWithoutTitle', compact('title'));
            $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
            $pdf->loadViewHeavy('pdf.oxigeno.movimientoContenedor', compact('resultado'));
            return $pdf->stream('reporte movimiento de oxigeno.pdf');
        } else {

            return (new MovimientosContendores())->records($movimientos)
                ->download('movimientos de contenedores' . Carbon::now() . '.xlsx');
        }
    }
}
