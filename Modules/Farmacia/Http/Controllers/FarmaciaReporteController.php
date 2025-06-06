<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use App\Exports\IciDiarioExport;
use App\Exports\IciMensualExport;
use App\Exports\SaldoAlmacenDetallado;
use App\Exports\SaldoAlmacenDetalleExport;
use App\Exports\SaldoAlmacenDettallado;
use App\Exports\SaldoAlmacenGeneralExport;
use App\Http\Controllers\Controller;
use App\Models\Facturacion\Paciente;
use App\Models\Farmacia\FactCatalogoBienesInsumos;
use App\Models\Farmacia\FactCatalogoPaquete;
use App\Models\Farmacia\IciDiario;
use App\Models\Farmacia\IciMensual;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class FarmaciaReporteController extends Controller
{
    public function reporte_ici_diario(Request $request)
    {
        $fecha = $request->fecha;
        $tiempo = strtotime($fecha);
        $dia = date("d", $tiempo);
        $mes = date("m", $tiempo);
        $anio = date("Y", $tiempo);
        $periodo = $anio . $mes . $dia;
        $detalles = IciDiario::with('item')->where('PERIODO', $periodo)->get();
        dd($detalles);
        return Excel::download(new IciDiarioExport($detalles, $periodo), "ICIDIARIO-$periodo.xlsx");
        //        return view('excel.Farmacia.IciDiario', compact('detalles', 'periodo'));
    }

    public function reporte_ici_mensual(Request $request)
    {
        $fecha = $request->fecha;
        $tiempo = strtotime($fecha);
        $dia = date("d", $tiempo);
        $mes = date("m", $tiempo);
        $anio = date("Y", $tiempo);
        $periodo = $anio . $mes;
        $detalles = IciMensual::where('annomes', $periodo)->get();
        return Excel::download(new IciMensualExport($detalles, $periodo), "ICIMENSUAL-$periodo.xlsx");
    }

    private function getNombreAlmacen($id)
    {
        $detalles = DB::select("exec HGJ_FARM_ALMACENES_SELECCIONAR_POR_ID ?", [$id]);
        if (count($detalles) > 0) {
            return implode(', ',collect($detalles)->pluck('descripcion')->toArray());
        }else{
            return 'Todas las farmacias';
        }
        //return $detalles[0]->descripcion ?? 'Todas las farmacias';
    }


    public function reporte_saldo_almacen(Request $request)
    {
        $selectedAllFarm = $request->selectedAllFarm;
        $almacen = json_decode($request->almacen);
        $almacen = implode(', ', $almacen);
        if ($selectedAllFarm == 1) $almacen = -1;
        $orden = $request->orden;
        $detalle = $request->detalle;
        $filtrosTexto = $this->getNombreAlmacen($almacen);
        $filtrosTexto .= " - Orden: " . ($orden == 0 ? 'por código' : 'por nombre');

        if ($request->consolidado === "1") {
            return $this->reporte_consolidado($almacen, $orden, $filtrosTexto);
        }

        $detalles = DB::select("exec HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN ?, ?, ?, '0'", [$almacen, $orden, $detalle]);
        $detalles = collect($detalles);
        // $detalles = $detalles->sortBy('CantidadLote');
        // dd($detalles->where('CantidadLote','<',0));
        //Sort by CantidadLote
        $fecha = date("dmY");



        if ($detalle === "1") {
            foreach ($detalles as $detalle) {
                $detalle->Precio = (float)$detalle->Precio;
                $detalle->cantidad = (int)$detalle->cantidad;
                $detalle->StockMinimo = (int)$detalle->StockMinimo;
            }
            return Excel::download(new SaldoAlmacenGeneralExport($detalles, $filtrosTexto), "SALDOALMACEN-GENERAL-$fecha.xlsx");
        } else {
            foreach ($detalles as $detalle) {
                $detalle->Precio = (float)$detalle->Precio;
                $fecha = new Carbon($detalle->FechaVencimiento);
                $detalle->FechaVencimiento = $fecha->format('d-m-Y');
                $detalle->CantidadLote = (int)$detalle->CantidadLote;
            }
            return Excel::download(new SaldoAlmacenDetalleExport($detalles, $filtrosTexto), "SALDOALMACEN-DETALLE-$fecha.xlsx");
        }
    }

    public function reporte_saldo_almacen_componentes(Request $request)
    {
        $solicitud = $request->solicitud;
        switch ($solicitud) {
                // Retorna lista de almacenes para combobox
            case 'combo_almacenes': {
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec farmAlmacenSeleccionarTodosMenosExternos");
                    return $respuestas;
                }
                break;

                // Retorna listado de producto con el stock total del establecimiento
            case 'lista_total': {
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec SaldoTotalDelEstablecimiento");
                    foreach ($respuestas as $respuesta) {
                        $respuesta->SaldoTotal = (int)$respuesta->SaldoTotal;
                    }
                    return $respuestas;
                }
                break;

                // Retorna listado de productos existente en cada uno de los almacenes
            case 'lista_codigo': {
                    $idProducto = $request->codigo;
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec SaldoDetalladoPorItemSeleccionarPorCodigo ?", [$idProducto]);
                    foreach ($respuestas as $respuesta) {
                        $respuesta->cantidad = (int)$respuesta->cantidad;
                        $respuesta->PrecPond = (float)$respuesta->PrecPond;
                        $respuesta->Importe = (float)$respuesta->Importe;
                    }
                    return $respuestas;
                }
                break;
                // Retorna listado de productos con stock por id de almacen
            case 'lista_almacen': {
                    $almacen = $request->almacen;
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec SaldoTotalPorAlmacen ?", [$almacen]);
                    foreach ($respuestas as $respuesta) {
                        $respuesta->SaldoTotal = (float)$respuesta->SaldoTotal;
                    }
                    return $respuestas;
                }
                break;
                // Retorna listado de lotes por un almacen y id de producto especifico
            case 'lista_codigo_almacen': {
                    $almacen = $request->almacen;
                    $idProducto = $request->id_producto;
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec farmSaldoDetalladoPorIdProductoIdAlmacen ?, ?", [$almacen, $idProducto]);
                    foreach ($respuestas as $respuesta) {
                        $respuesta->Cantidad = (int)$respuesta->Cantidad;
                        $respuesta->Precio = (float)$respuesta->Cantidad;
                        $fecha = new Carbon($respuesta->FechaVencimiento);
                        $respuesta->FechaVencimiento = $fecha->format('d-m-Y');
                    }
                    return $respuestas;
                }
                break;
        }
    }

    private function relacionMesesPorPaciente($idPaciente, $fechaInicio, $fechaFin)
    {
        return DB::select("exec HGJ_FARM_MESES_POR_PACIENTE ?, ?, ?", [$idPaciente, $fechaInicio, $fechaFin]);
    }

    private function relacionMesesPorCuenta($idCuentaAtencion)
    {
        return DB::select("exec HGJ_FARM_MESES_POR_CUENTA ?", [$idCuentaAtencion]);
    }

    private function reporte_consumo_paciente_perfil($idPaciente, $idCuentaAtencion, $fechaInicio, $fechaFin, $idPerfil)
    {

        // Realizar consulta de datos
        $respuestas = DB::select("SET NOCOUNT ON; exec HGJ_FARM_CONSUMO_PACIENTE_PERFIL ?, ?, ?, ?, ?", [$idPaciente, $fechaInicio, $fechaFin, $idCuentaAtencion, $idPerfil]);
        return $respuestas;
    }

    private function reporte_consumo_paciente_data($idPaciente, $idCuentaAtencion, $fechaInicio, $horaInicio, $fechaFin, $horaFin, $tipo = "fechas")
    {
        // Construir cabecera
        $cabecera = array();
        $cabecera[] = ["text" => "CÓDIGO", "value" => "codigo"];
        $cabecera[] = ["text" => "PRODUCTO", "value" => "denominacion"];
        $cabecera[] = ["text" => "P.U.", "value" => "precio"];
        $cabecera[] = ["text" => "CIE10", "value" => "cod_diagnostico"];
        $cabecera[] = ["text" => "DIAG", "value" => "diagnostico"];

        // Realizar consulta de datos
        $respuestas = DB::select("SET NOCOUNT ON; exec HGJ_FARM_CONSUMO_PACIENTE ?, ?, ?, ?, ?, ?, ?", [$idPaciente, $fechaInicio, $horaInicio, $fechaFin, $horaFin, $idCuentaAtencion, $tipo]);

        // Agregar nuevas columnas a cabecera
        if (count($respuestas) > 0) {
            $tempCabecera = array_keys((array)$respuestas[0]);

            // Eliminar columnas ya indicadas previamente
            $cabeceraInicial = ["codigo", "denominacion", "precio", "cod_diagnostico", "diagnostico"];
            foreach ($cabeceraInicial as $itemCabecera) {
                if (($key = array_search($itemCabecera, $tempCabecera)) !== false) {
                    unset($tempCabecera[$key]);
                }
            }

            // Formatear fechas para columnas
            foreach ($tempCabecera as $itemCabecera) {
                if (!in_array($itemCabecera, ["cantidad_total", "precio_total"])) {
                    $fechaCorta = ($tipo === "web") ? date("d-m-Y", strtotime($itemCabecera)) : date("d", strtotime($itemCabecera));
                    foreach ($respuestas as $respuesta) {
                        $respuesta->$fechaCorta = $respuesta->$itemCabecera;
                        unset($respuesta->$itemCabecera);

                        // Formatear precios
                        $respuesta->precio = round($respuesta->precio, 4);
                        $respuesta->precio_total = round($respuesta->precio_total, 4);
                    }
                    $itemCabecera = $fechaCorta;
                    $cabecera[] = ["text" => $itemCabecera, "value" => $itemCabecera];
                } else {
                    $cabecera[] = ["text" => ($itemCabecera == "cantidad_total") ? "CANT. TOT." : "PREC. TOT.", "value" => $itemCabecera];
                }
            }
        }

        // Retornar datos
        return ["cabecera" => $cabecera, "listado" => $respuestas];
    }

    public function reporte_consumo_paciente_componentes(Request $request)
    {
        $solicitud = $request->solicitud;

        switch ($solicitud) {
            case 'combo-perfil': {
                    $perfiles = FactCatalogoPaquete::getPerfilesReporteConsumo();
                    return $perfiles;
                }
                break;
            case 'listado-consumo': {
                    // Parametros de consulta
                    $idPaciente = $request->IdPaciente;
                    $idAtencion = $request->IdAtencion;
                    $idCuentaAtencion = $request->IdCuentaAtencion;
                    $fechaInicio = $request->FechaInicio;
                    $fechaFin = $request->FechaFin;
                    return $this->reporte_consumo_paciente_data($idPaciente, $idCuentaAtencion, $fechaInicio, null, $fechaFin, null, 'web');
                }
                break;
            case 'listado-perfil': {
                    // Parametros de consulta
                    $idPaciente = $request->IdPaciente;
                    $idAtencion = $request->IdAtencion;
                    $idCuentaAtencion = $request->IdCuentaAtencion;
                    $fechaInicio = $request->FechaInicio;
                    $fechaFin = $request->FechaFin;
                    $idPerfil = $request->IdPerfil;
                    return $this->reporte_consumo_paciente_perfil($idPaciente, $idCuentaAtencion, $fechaInicio,  $fechaFin, $idPerfil);
                }
                break;
        }
    }

    private function getDatosEncabezadoPdf()
    {
        $cabecera = array();
        $cabecera["nombre_establecimiento"] = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 205")[0]->ValorTexto;
        $cabecera["ruc"]                    = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 339")[0]->ValorTexto;
        $cabecera["direccion"]              = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 206")[0]->ValorTexto;
        $cabecera["usuario"]                = Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        return $cabecera;
    }

    private function getCabeceraReporteConsumoDiagnostico($idPaciente, $idCuentaAtencion, $fechaInicio, $horaInicio, $fechaFin, $horaFin)
    {
        $datosCabeceraReporte = array();
        $datosCabeceraReporte["filtro"] = ($idCuentaAtencion == null or $idCuentaAtencion == 0) ? "Por paciente, Fecha inicio: $fechaInicio - Fecha fin: $fechaFin" : " Por N° de cuenta";

        if ($idCuentaAtencion == null or $idCuentaAtencion == 0) {
            $datosCabeceraReporte["paciente"] = PacienteController::descripcionCorta($idPaciente)->descrip_paciente;
        } else {
            $peticion = AtencionController::descripcionCorta($idCuentaAtencion);
            $datosCabeceraReporte["paciente"] = $peticion->descrip_paciente . '<br>' . $peticion->descrip_cuenta;
        }

        return $datosCabeceraReporte;
    }

    public function reporte_consumo_paciente_pdf(Request $request)
    {
        ini_set("pcre.backtrack_limit", "9999999");
        // Parametros de solicitud
        $idPaciente = $request->IdPaciente;
        $idAtencion = $request->IdAtencion ?? 0;
        $idCuentaAtencion = $request->IdCuentaAtencion ?? 0;
        $fechaInicio = $request->FechaInicio;
        $fechaFin = $request->FechaFin;
        $horaInicio = null;
        $horaFin = null;
        $idPerfil = $request->IdPerfil;


        // Parametros de cabecera de pagina
        $datosEncabezadoPdf = (object)$this->getDatosEncabezadoPdf();

        // Parametros de cabecera del reporte
        $datosCabeceraReporte = (object) $this->getCabeceraReporteConsumoDiagnostico($idPaciente, $idCuentaAtencion, $fechaInicio, $horaInicio, $fechaFin, $horaFin);

        // --------------------------------------------------------------------------
        // INICIALIZAR REPORTE PDF
        $pdf = new MPDFClass(["margin_top" => 20, "format" => "A4", "title" => "Reporte de consumo por paciente", "orientation" => "landscape"]);

        // AGREGAR PÁGINAS
        $mesesReporte = ($idCuentaAtencion == 0) ? $this->relacionMesesPorPaciente($idPaciente, $fechaInicio, $fechaFin) : $this->relacionMesesPorCuenta($idCuentaAtencion);
        $pdf->loadHeaderView('pdf.farmacia.header_landscape', compact('datosEncabezadoPdf'));

        foreach ($mesesReporte as $key => $mesReporte) {
            $mesDescripcion = $mesReporte->descrip_mes . ' ' . $mesReporte->anio;
            $listadoConsumo = $this->reporte_consumo_paciente_data($idPaciente, $idCuentaAtencion, $mesReporte->fecha_inicio, $horaInicio, $mesReporte->fecha_fin, $horaFin);
            $datosEncabezadoConsumo = $listadoConsumo["cabecera"];
            $listadoConsumo = $listadoConsumo["listado"];

            if ($key == 0) {
                $pdf->loadView('pdf.farmacia.consumo_paciente', compact('datosCabeceraReporte', 'datosEncabezadoConsumo', 'listadoConsumo', 'mesDescripcion'));
            } else {
                $pdf->addView('pdf.farmacia.consumo_paciente', compact('datosCabeceraReporte', 'datosEncabezadoConsumo', 'listadoConsumo', 'mesDescripcion'), [], true);
            }
        }

        // Agregar hoja de perfil
        if (isset($idPerfil) and $idPerfil != "null" and $idPerfil != null) {
            $listadoPerfil = $this->reporte_consumo_paciente_perfil($idPaciente, $idCuentaAtencion, $fechaInicio, $fechaFin, $idPerfil);
            $pdf->addView('pdf.farmacia.consumo_paciente_perfil', compact('datosCabeceraReporte', 'listadoPerfil'), [], true);
        }

        $pdf->stream();

        // Generar Pdf de consumo
        //        return view('pdf.farmacia.consumo_paciente', compact('datosCabeceraReporte','datosEncabezadoPdf', 'datosEncabezadoConsumo', 'listadoConsumo'));

    }

    public function reporte_consolidado($almacen, $orden, $filtrosTexto)
    {
        $query = DB::connection("sqlsrv_sigh")->table('farmSaldoDetallado as d')
            ->select(
                "s.idAlmacen",
                "s.idProducto",
                "d.Precio",
                "d.Lote",
                "d.FechaVencimiento",
                "i.Codigo",
                "i.Nombre",
                "d.Cantidad",
                "i.StockMinimo",
                "s.IdTipoSalidaBienInsumo",
                "i.TipoProducto",
                "i.FormaFarmaceutica",
                "i.PrecioDistribucion",
                "a.descripcion as Almacen",
            )
            ->join('farmSaldo as s', 'd.idProducto', '=', 's.idProducto', 'left outer')
            ->join('FactCatalogoBienesInsumos as i', 's.idProducto', '=', 'i.IdProducto', 'left outer')
            ->join('farmAlmacen as a', 's.idAlmacen', '=', 'a.idAlmacen', 'left outer')
            ->where("d.Cantidad", "!=", 0);

        if ($almacen != '-1') {
            $alm_arr = explode(",", $almacen);
            $query->whereIn('s.IdAlmacen', $alm_arr);
        }
        if ($orden == 0) {
            $query->orderBy('i.Codigo', 'asc');
        } else {
            $query->orderBy('i.Nombre', 'asc');
        }
        $data = $query->get();
        $data = $data->groupBy('Codigo');
        //dd($data['00056']);
        $resources['detalles'] = $data;
        $resources['filtrosTexto'] = $filtrosTexto;

        return commonExport()
            ->resources($resources, 'excel.Farmacia.SaldoAlmacenAgrupado')
            ->download('SALDO ALMACEN' . Carbon::now() . '.xlsx');
    }
    public function getSaldoDetallado($request){
        $queryAlm = isset($request->almacenId) ? " AND farmMovimiento.idAlmacenDestino = $request->almacenId " : "";
        $queryAlmJoin = isset($request->almacenId) ? " INNER JOIN farmMovimiento ON farmMovimientoDetalle.MovNumero = farmMovimiento.MovNumero AND farmMovimientoDetalle.MovTipo = farmMovimiento.MovTipo " : "";
        $data = DB::connection("sqlsrv_sigh")->table('farmSaldoDetallado as sd')
                            ->join('FactCatalogoBienesInsumos as cbi', 'cbi.IdProducto','=','sd.idproducto')
                            ->join('farmAlmacen as fa','fa.idAlmacen','=','sd.idAlmacen')
                            ->select('cbi.IdProducto',
                                    'cbi.Codigo',
                                    'cbi.Nombre',
                                    'sd.Lote',
                                    DB::raw("STUFF(
                                        (
                                            SELECT DISTINCT '; ' + REPLACE(RegistroSanitario, ' ', '')
                                            FROM farmMovimientoDetalle ".
                                            $queryAlmJoin.
                                            "WHERE idProducto = sd.idProducto
                                                AND Lote = sd.Lote
                                                AND FechaVencimiento = sd.FechaVencimiento
                                                AND IdTipoSalidaBienInsumo = sd.IdTipoSalidaBienInsumo
                                                AND farmMovimientoDetalle.MovTipo = 'E'
                                                AND RegistroSanitario IS NOT NULL
                                                AND RegistroSanitario <> 'null'".
                                                $queryAlm .
                                            "FOR XML PATH(''), TYPE
                                        ).value('.', 'NVARCHAR(MAX)'), 1, 2, '') as RegistroSanitario"),
                                    'fa.descripcion',
                                    DB::raw('CAST(sd.Cantidad AS decimal(10, 2)) as Cantidad'),
                                    DB::raw("REPLACE(FORMAT(sd.Precio, '0.##'), ',', '.') as Precio"),
                                    DB::raw("REPLACE(FORMAT(cbi.PrecioDistribucion, '0.##'), ',', '.') as PrecioDistribucion"),
                                    DB::raw("CONVERT(varchar,sd.FechaVencimiento, 105) as FechaVencimiento"))
                            ->where('sd.Cantidad','<>',0)
                            ->when($request->productoCodigo, function($q, $value){
                                $q->where('cbi.Codigo',$value);
                            })
                            ->when($request->lote, function($q, $value){
                                $q->where('sd.Lote',$value);
                            })
                            ->when($request->almacenId != null, function($q) use($request){
                                $q->where('sd.idAlmacen',$request->almacenId);
                            })
                            ->when($request->productoId, function($q,$value){
                                $q->where('sd.idproducto',$value);
                            })
                            ->orderBy('fa.idAlmacen')
                            ->orderBy('cbi.IdProducto');
        return $data;
    }

    public function reporteSaldoDetallado(Request $request){
        return $this->getSaldoDetallado($request)->paginate($request->itemsPerPage);

    }

    public function reporteSaldoDetalladoExcel(Request $request){
       $data = $this->getSaldoDetallado($request)->get();
       return Excel::download(new SaldoAlmacenDetallado ($data), 'reporteFarmacia.xlsx');
    }
    public function buscarProducto(Request $request){
        $dato = $request->data;
        $data = CatalogoBienInsumo::where('Nombre','LIKE',"%$dato%")->displaySelect();
        return $data;
    }
}
