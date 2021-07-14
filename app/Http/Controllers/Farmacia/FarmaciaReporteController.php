<?php

namespace App\Http\Controllers\Farmacia;

use App\Exports\IciDiarioExport;
use App\Exports\IciMensualExport;
use App\Exports\SaldoAlmacenDetalleExport;
use App\Exports\SaldoAlmacenGeneralExport;
use App\Http\Controllers\Controller;
use App\Models\Farmacia\IciDiario;
use App\Models\Farmacia\IciMensual;
use Carbon\Carbon;
use Illuminate\Http\Request;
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
        $detalles = IciDiario::where('PERIODO', $periodo)->get();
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
        $detalles = DB::connection("sqlsrv_sigh")->select("exec farmAlmacenSeleccionarPorId ?", [$id]);
        return $detalles[0]->descripcion ?? 'Todas las farmacias';
    }


    public function reporte_saldo_almacen(Request $request)
    {
        $almacen = $request->almacen;
        $orden = $request->orden;
        $detalle = $request->detalle;
        $detalles = DB::connection("sqlsrv_sigh")->select("exec FarmDevuelveSaldosConSinLotesPorAlmacen ?, ?, ?, '0'", [$almacen, $orden, $detalle]);
        $detalles = collect($detalles);
        $fecha = date("dmY");

        $filtrosTexto = $this->getNombreAlmacen($almacen);
        $filtrosTexto .= " - Orden: " . ($orden == 0 ? 'por código' : 'por nombre');

        if ($detalle === "1") {
            foreach ($detalles as $detalle) {
                $detalle->Precio = (double)$detalle->Precio;
                $detalle->cantidad = (int)$detalle->cantidad;
                $detalle->StockMinimo = (int)$detalle->StockMinimo;
            }
            return Excel::download(new SaldoAlmacenGeneralExport($detalles, $filtrosTexto), "SALDOALMACEN-GENERAL-$fecha.xlsx");
        } else {
            foreach ($detalles as $detalle) {
                $detalle->Precio = (double)$detalle->Precio;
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
            case 'combo_almacenes':
                {
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec farmAlmacenSeleccionarTodosMenosExternos");
                    return $respuestas;
                }
                break;

            // Retorna listado de producto con el stock total del establecimiento
            case 'lista_total':
                {
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec SaldoTotalDelEstablecimiento");
                    foreach ($respuestas as $respuesta) {
                        $respuesta->SaldoTotal = (int)$respuesta->SaldoTotal;
                    }
                    return $respuestas;
                }
                break;

            // Retorna listado de productos existente en cada uno de los almacenes
            case 'lista_codigo':
                {
                    $idProducto = $request->codigo;
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec SaldoDetalladoPorItemSeleccionarPorCodigo ?", [$idProducto]);
                    foreach ($respuestas as $respuesta) {
                        $respuesta->cantidad = (int)$respuesta->cantidad;
                        $respuesta->PrecPond = (double)$respuesta->PrecPond;
                        $respuesta->Importe = (double)$respuesta->Importe;
                    }
                    return $respuestas;
                }
                break;
            // Retorna listado de productos con stock por id de almacen
            case 'lista_almacen':
                {
                    $almacen = $request->almacen;
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec SaldoTotalPorAlmacen ?", [$almacen]);
                    foreach ($respuestas as $respuesta) {
                        $respuesta->SaldoTotal = (double)$respuesta->SaldoTotal;
                    }
                    return $respuestas;
                }
                break;
            // Retorna listado de lotes por un almacen y id de producto especifico
            case 'lista_codigo_almacen':
                {
                    $almacen = $request->almacen;
                    $idProducto = $request->id_producto;
                    $respuestas = DB::connection("sqlsrv_sigh")->select("exec farmSaldoDetalladoPorIdProductoIdAlmacen ?, ?", [$almacen, $idProducto]);
                    foreach ($respuestas as $respuesta) {
                        $respuesta->Cantidad = (int)$respuesta->Cantidad;
                        $respuesta->Precio = (double)$respuesta->Cantidad;
                        $fecha = new Carbon($respuesta->FechaVencimiento);
                        $respuesta->FechaVencimiento = $fecha->format('d-m-Y');
                    }
                    return $respuestas;
                }
                break;
        }
    }

    public function reporte_consumo_paciente_componentes(Request $request)
    {
        $solicitud = $request->solicitud;
        switch ($solicitud) {
            case 'listado-consumo':
                {
                    // Parametros de consulta
                    $idPaciente = $request->IdPaciente;
                    $idAtencion = $request->IdAtencion;
                    $fechaInicio = $request->FechaInicio;
                    $fechaFin = $request->FechaFin;
                    $horaInicio = null;
                    $horaFin = null;

                    // Construir cabecera
                    $cabecera = array();
                    $cabecera[] = ["text" => "CÓDIGO", "value" => "codigo"];
                    $cabecera[] = ["text" => "PRODUCTO", "value" => "denominacion"];
                    $cabecera[] = ["text" => "P.U.", "value" => "precio"];
                    $cabecera[] = ["text" => "CIE10", "value" => "cod_diagnostico"];
                    $cabecera[] = ["text" => "DIAG", "value" => "diagnostico"];

                    // Realizar consulta de datos
                    $respuestas = DB::connection("sqlsrv_sigh")->select("SET NOCOUNT ON; exec HGJ_SP_REPORTE_CONSUMO_PACIENTE ?, ?, ?, ?, ?, ?", [$idPaciente, $fechaInicio, $horaInicio, $fechaFin, $horaFin, $idAtencion]);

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
                        foreach ($tempCabecera as $itemCabecera)
                        {
                            if (!in_array($itemCabecera, ["cantidad_total", "precio_total"]))
                            {
                                $fechaCorta = date("d-m", strtotime($itemCabecera));
                                foreach ($respuestas as $respuesta) {
                                    $respuesta->$fechaCorta = $respuesta->$itemCabecera;
                                    unset($respuesta->$itemCabecera);

                                    // Formatear precios
                                    $respuesta->precio = round($respuesta->precio, 4);
                                    $respuesta->precio_total = round($respuesta->precio_total, 4);
                                }
                                $itemCabecera = $fechaCorta;
                                $cabecera[] = ["text" => $itemCabecera, "value" => $itemCabecera];
                            }
                            else
                            {
                                $cabecera[] = ["text" => ($itemCabecera=="cantidad_total")?"CANT. TOTAL":"PRECIO TOTAL", "value" => $itemCabecera];
                            }

                        }
                    }

                    // Retornar datos
                    return ["cabecera" => $cabecera, "listado" => $respuestas];

                }
                break;
            case 'listado-perfil':
                {

                }
                break;
        }
    }

    public function reporte_consumo_paciente_pdf(Request $request)
    {
        // Parametros de consulta
        $idPaciente = $request->IdPaciente;
        $idAtencion = $request->IdAtencion;
        $fechaInicio = $request->FechaInicio;
        $fechaFin = $request->FechaFin;
        $horaInicio = null;
        $horaFin = null;

    }

}
