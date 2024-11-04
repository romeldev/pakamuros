<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Classes\MPDFClass;
use App\SIGH\Models\Common\FarmAlmacen;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\InformeConsumoIntegradoResource;

class InformeConsumoIntegradoController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request->all());
        $records = $query->get();
        return response()->json(InformeConsumoIntegradoResource::collection($records));
    }

    public function export(Request $request, $formato)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $usuarioGenera = auth()->user()->FullName;
        $meta = $this->filters($request->all());
        $mpdf = new MPDFClass(['format' => 'Legal', 'margin_top' => 25, 'orientation' => 'L']);
        $mpdf->loadHeaderView('farmacia::reports.ICIDiario.header', compact('meta'));
        //BODY
        $data = $this->getData($request->all())->get();
        $records = InformeConsumoIntegradoResource::collection($data)->resolve();
        // $records = [];
        $mpdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . "Generado por: " . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $html = view('farmacia::reports.ICIDiario.body', compact('records'))->render();
        $mpdf->loadHTML($html);
        return $mpdf->stream('Informe de consumo integrado ' . Carbon::now() . '.pdf');
    }

    private function getData($request): \Illuminate\Database\Query\Builder
    {
        ini_set('memory_limit', '-1');
        $fechaIni = Carbon::parse($request['fechaInicio'])->format('d-m-Y H:i');
        $fechaFin = Carbon::parse($request['fechaFin'])->format('d-m-Y H:i');
        $idAlmacen = $request['almacenId'];
        $query = DB::table("SISJAEN.dbo.hgj_ici_diario_fn('$fechaIni', '$fechaFin', $idAlmacen)")
            ->selectRaw("
                *,
                CAST('$fechaIni' AS  DATETIME) AS FechaIni,
                CAST('$fechaFin' AS  DATETIME) AS FechaFin
            ")
            // ->whereRaw("
            //                 EXISTS (
            //                     SELECT 1
            //                     FROM SIGH.dbo.SaldoCalcView
            //                     WHERE IdProducto = IdProducto
            //                     AND IdAlmacen = $idAlmacen
            //                     AND Saldo > 0
            //                 )
            // ")
            ->where(function ($q) {
                $q->where('Entradas', '>', 0)
                    ->orWhere('TotalSalidas', '>', 0)
                    ->orWhere('DonacionIngreso', '>', 0)
                    ->orWhere('DonacionTotalSalida', '>', 0);
            })
            ->orderBy('Nombre');

        $codigo = isset($request['codigo']) ? $request['codigo'] : null;
        $query->when($codigo, function ($q, $value) {
            if (esEntero($value)) {
                $value = (int) $value;
                return $q->where(DB::raw("TRY_CAST(Codigo AS BIGINT)"), $value);
            } else {
                return $q->where('Codigo', $value);
            }
        });

        return $query;
    }
    // private function getData($request): \Illuminate\Database\Eloquent\Builder
    // {
    //     ini_set('memory_limit', '-1');
    //     $fechaIni = Carbon::parse($request['fechaInicio'])->format('d-m-Y H:i');
    //     $fechaFin = Carbon::parse($request['fechaFin'])->format('d-m-Y H:i');
    //     $idAlmacen = $request['almacenId'];
    //     $query =  CatalogoBienInsumo::selectRaw("
    //     *,
    //     CAST('$fechaIni' AS  DATETIME) AS FechaIni,
    //     CAST('$fechaFin' AS  DATETIME) AS FechaFin,
    // 	SISJAEN.dbo.v_precio(IdProducto, $idAlmacen) AS PRECIO_OPERACION,
    // 	SISJAEN.dbo.v_saldo_anterior('$fechaIni',IdProducto, $idAlmacen) as SALDO,
    // 	SISJAEN.dbo.v_entradas('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as INGRE,
    //     SISJAEN.dbo.v_sismed_ventas('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as VENTA,
    // 	SISJAEN.dbo.v_sismed_sis('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as SIS,
    // 	SISJAEN.dbo.v_sismed_intersan('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as INTER_SAN,
    // 	SISJAEN.dbo.v_sismed_facperd('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as FAC_PERD,	-- HACER CONSULTA QUE INCLUYE ESTE ITEM,
    // 	SISJAEN.dbo.v_sismed_defnac('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as DEFNAC,
    // 	SISJAEN.dbo.v_sismed_exo('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as EXO,			-- REVISAR CUANDO OCURRE EXONERACION
    // 	SISJAEN.dbo.v_sismed_soat('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as SOAT,
    // 	SISJAEN.dbo.v_sismed_credhosp('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as CREDHOSP,
    // 	SISJAEN.dbo.v_sismed_otrconv('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as OTR_CONV,
    // 	SISJAEN.dbo.v_sismed_devol('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as DEVOL,
    // 	SISJAEN.dbo.v_sismed_vencido('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as VENCIDO,
    // 	SISJAEN.dbo.v_sismed_merma('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as MERMA,
    // 	SISJAEN.dbo.v_sismed_distri('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as DISTRI,
    // 	SISJAEN.dbo.v_sismed_transf('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as TRANSF,
    // 	SISJAEN.dbo.v_sismed_ventains('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as VENTAINST,
    // 	SISJAEN.dbo.v_sismed_devven('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as DEV_VEN,
    // 	SISJAEN.dbo.v_sismed_devmerma('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as DEV_MERMA,
    // 	SISJAEN.dbo.v_sismed_otrassal('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as OTRAS_SAL,
    // 	SISJAEN.dbo.v_sismed_total('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) as TOTAL,
    // 	SISJAEN.dbo.v_sismed_stockfin('$fechaFin', IdProducto, $idAlmacen) as STOCK_FIN,
    // 	SISJAEN.dbo.v_sismed_fecexp('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) AS FEC_EXP,
    // 	SISJAEN.dbo.v_sismed_total('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) AS REQUERIMIENTO,
    // 	SISJAEN.dbo.v_saldo_anterior_donacion('$fechaIni', IdProducto, $idAlmacen) AS DO_SALDO,
    // 	SISJAEN.dbo.v_entradas_donacion('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) AS DO_INGRE,
    // 	SISJAEN.dbo.v_sismed_sal_donacion('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) AS DO_CON,
    // 	SISJAEN.dbo.v_sismed_otr_donacion('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) AS DO_OTR,
    // 	SISJAEN.dbo.v_sismed_total_donacion('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) AS DO_TOT,
    // 	SISJAEN.dbo.v_sismed_stockfin_donacion('$fechaFin', IdProducto, $idAlmacen) AS DO_STK,
    // 	SISJAEN.dbo.v_sismed_fecexp_donacion('$fechaIni', '$fechaFin', IdProducto, $idAlmacen) AS DO_FECEXP
    //     ")
    //     ->with([
    //         'TipoSalida',
    //     ])->whereHas('saldosCalc', function ($q) use ($request) {
    //         $q->where('Saldo', '>', 0)
    //         ->where('IdAlmacen', $request['almacenId']);
    //     })
    //     ->orderBy('Nombre');

    //     isset($request['IdTipoSalida']) &&  $query->where('idTipoSalidaBienInsumo', $request['IdTipoSalida']);
    //     isset($request['codigo']) &&  $query->where('Codigo', $request['codigo']);
    //     // dd($query->get()->toArray());

    //     return $query;
    // }

    private function filters($request)
    {
        $filtros['fechaIni'] = Carbon::parse($request['fechaInicio'])->format('d-m-Y H:i');
        $filtros['fechaFin'] = Carbon::parse($request['fechaFin'])->format('d-m-Y H:i');
        $filtros['almacen'] = FarmAlmacen::find($request['almacenId'])->descripcion;
        $insumo = CatalogoBienInsumo::where('Codigo', $request['codigo'])->first();
        $filtros['insumo'] = $insumo ? "($insumo->Codigo) $insumo->Nombre" : null;
        return $filtros;
    }
}
