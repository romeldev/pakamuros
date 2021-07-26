<?php

namespace App\Http\Controllers\Farmacia;

use App\Classes\MPDFClass;
use App\Exports\IciDiarioExport;
use App\Exports\IciMensualExport;
use App\Exports\SaldoAlmacenDetalleExport;
use App\Exports\SaldoAlmacenGeneralExport;
use App\Http\Controllers\Controller;
use App\Models\Facturacion\Paciente;
use App\Models\Farmacia\FactCatalogoPaquete;
use App\Models\Farmacia\IciDiario;
use App\Models\Farmacia\IciMensual;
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

    private function relacionMesesPorPaciente($idPaciente, $fechaInicio, $fechaFin)
    {
        return DB::connection("sqlsrv_sigh")->select("exec HGJ_SP_FARMACIA_MESES_POR_PACIENTE ?, ?, ?", [$idPaciente, $fechaInicio, $fechaFin]);
    }

    private function relacionMesesPorCuenta($idCuenta)
    {
        return DB::connection("sqlsrv_sigh")->select("exec HGJ_SP_FARMACIA_MESES_POR_CUENTA ?", [$idCuenta]);
    }

    private function reporte_consumo_paciente_perfil($idPaciente, $idAtencion, $fechaInicio, $fechaFin, $idPerfil)
    {

        // Realizar consulta de datos
        $respuestas = DB::connection("sqlsrv_sigh")->select("SET NOCOUNT ON; exec HGJ_SP_REPORTE_CONSUMO_PACIENTE_PERFIL ?, ?, ?, ?, ?", [$idPaciente, $fechaInicio, $fechaFin, $idAtencion, $idPerfil]);
        return $respuestas;
    }

    private function reporte_consumo_paciente_data($idPaciente, $idAtencion, $fechaInicio, $horaInicio, $fechaFin, $horaFin, $tipo = "fechas")
    {
        // Construir cabecera
        $cabecera = array();
        $cabecera[] = ["text" => "CÓDIGO", "value" => "codigo"];
        $cabecera[] = ["text" => "PRODUCTO", "value" => "denominacion"];
        $cabecera[] = ["text" => "P.U.", "value" => "precio"];
        $cabecera[] = ["text" => "CIE10", "value" => "cod_diagnostico"];
        $cabecera[] = ["text" => "DIAG", "value" => "diagnostico"];

        // Realizar consulta de datos
        $respuestas = DB::connection("sqlsrv_sigh")->select("SET NOCOUNT ON; exec HGJ_SP_REPORTE_CONSUMO_PACIENTE ?, ?, ?, ?, ?, ?, ?", [$idPaciente, $fechaInicio, $horaInicio, $fechaFin, $horaFin, $idAtencion, $tipo]);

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
                    $fechaCorta = ($tipo === "web")?date("d-m-Y", strtotime($itemCabecera)):date("d", strtotime($itemCabecera));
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

        switch ($solicitud)
        {
            case 'combo-perfil':
            {
                $perfiles = FactCatalogoPaquete::getPerfilesReporteConsumo();
                return $perfiles;
            }
            break;
            case 'listado-consumo':
                {
                    // Parametros de consulta
                    $idPaciente = $request->IdPaciente;
                    $idAtencion = $request->IdAtencion;
                    $fechaInicio = $request->FechaInicio;
                    $fechaFin = $request->FechaFin;
                    return $this->reporte_consumo_paciente_data($idPaciente, $idAtencion, $fechaInicio, null, $fechaFin, null, 'web');
                }
                break;
            case 'listado-perfil':
                {
                    // Parametros de consulta
                    $idPaciente = $request->IdPaciente;
                    $idAtencion = $request->IdAtencion;
                    $fechaInicio = $request->FechaInicio;
                    $fechaFin = $request->FechaFin;
                    $idPerfil = $request->IdPerfil;
                    return $this->reporte_consumo_paciente_perfil($idPaciente, $idAtencion, $fechaInicio,  $fechaFin, $idPerfil);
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

    private function getCabeceraReporteConsumoDiagnostico($idPaciente, $idAtencion, $fechaInicio, $horaInicio, $fechaFin, $horaFin)
    {
        $datosCabeceraReporte = array();
        $datosCabeceraReporte["filtro"] = ($idAtencion == null or $idAtencion == 0)?"Por paciente, Fecha inicio: $fechaInicio - Fecha fin: $fechaFin":" Por N° de cuenta";

        if ($idAtencion == null or $idAtencion == 0)
        {
            $datosCabeceraReporte["paciente"] = PacienteController::descripcionCorta($idPaciente)->descrip_paciente;
        } else
        {
            $peticion = AtencionController::descripcionCorta($idAtencion);
            $datosCabeceraReporte["paciente"] = $peticion->descrip_paciente.'<br>'.$peticion->descrip_cuenta;
        }

        return $datosCabeceraReporte;
    }

    public function reporte_consumo_paciente_pdf(Request $request)
    {
        ini_set("pcre.backtrack_limit", "9999999");
        // Parametros de solicitud
        $idPaciente = $request->IdPaciente;
        $idAtencion = $request->IdAtencion ?? 0;
        $fechaInicio = $request->FechaInicio;
        $fechaFin = $request->FechaFin;
        $horaInicio = null;
        $horaFin = null;
        $idPerfil = $request->IdPerfil;


        // Parametros de cabecera de pagina
        $datosEncabezadoPdf = (object)$this->getDatosEncabezadoPdf();

        // Parametros de cabecera del reporte
        $datosCabeceraReporte = (object) $this->getCabeceraReporteConsumoDiagnostico($idPaciente, $idAtencion, $fechaInicio, $horaInicio, $fechaFin, $horaFin);

        // --------------------------------------------------------------------------
        // INICIALIZAR REPORTE PDF
        $pdf = new MPDFClass(["margin_top" => 20, "format" => "A4", "title" => "Reporte de consumo por paciente", "orientation" => "landscape"]);

        // AGREGAR PÁGINAS
        $mesesReporte = ($idAtencion == 0)?$this->relacionMesesPorPaciente($idPaciente, $fechaInicio, $fechaFin):$this->relacionMesesPorCuenta($idAtencion);
        $pdf->loadHeaderView('pdf.farmacia.header_landscape', compact('datosEncabezadoPdf'));

        foreach ($mesesReporte as $key => $mesReporte)
        {
            $mesDescripcion = $mesReporte->descrip_mes.' '.$mesReporte->anio;
            $listadoConsumo = $this->reporte_consumo_paciente_data($idPaciente, $idAtencion, $mesReporte->fecha_inicio, $horaInicio, $mesReporte->fecha_fin, $horaFin);
            $datosEncabezadoConsumo = $listadoConsumo["cabecera"];
            $listadoConsumo = $listadoConsumo["listado"];

            if($key == 0)
            {
                $pdf->loadView('pdf.farmacia.consumo_paciente', compact('datosCabeceraReporte', 'datosEncabezadoConsumo', 'listadoConsumo', 'mesDescripcion'));
            }
            else
            {
                $pdf->addView('pdf.farmacia.consumo_paciente', compact('datosCabeceraReporte', 'datosEncabezadoConsumo', 'listadoConsumo', 'mesDescripcion'), [], true);
            }
        }

        // Agregar hoja de perfil
        if(isset($idPerfil) and $idPerfil!="null" and $idPerfil!=null)
        {
            $listadoPerfil = $this->reporte_consumo_paciente_perfil($idPaciente, $idAtencion, $fechaInicio, $fechaFin, $idPerfil);
            $pdf->addView('pdf.farmacia.consumo_paciente_perfil', compact( 'datosCabeceraReporte','listadoPerfil'), [], true);
        }

        $pdf->stream();

        // Generar Pdf de consumo
//        return view('pdf.farmacia.consumo_paciente', compact('datosCabeceraReporte','datosEncabezadoPdf', 'datosEncabezadoConsumo', 'listadoConsumo'));



    }


    private function getCabeceraReporteConsumoMensual($nroCuenta, $nroMes)
    {
        $datosCabeceraReporte = array();
        $datosCabeceraReporte["filtro"] = "Por N° de cuenta";
        $peticion = AtencionController::descripcionCorta($nroCuenta);
        $datosCabeceraReporte["paciente"] = $peticion->descrip_paciente.'<br>'.$peticion->descrip_cuenta;

        $meses = $this->relacionMesesPorCuenta($nroCuenta);
        foreach ($meses as $row)
        {
            if($row->mes === $nroMes)
            {
                $datosCabeceraReporte["mes"] = $row->descrip_mes;
            }
        }
        return $datosCabeceraReporte;
    }

    public function reporte_consumo_cuenta_componentes (Request $request)
    {
        $nroCuenta = $request->nroCuenta;
        $resultado = DB::connection("sqlsrv_sigh")->select("exec atencionesSelecionarPorCuenta ?", [$nroCuenta]);
        if(count($resultado) > 0)
        {
            $resultado = $resultado[0];
            $fechaIngreso = ($resultado->FechaIngreso)?(new Carbon($resultado->FechaIngreso))->format('d-m-Y'):'';
            $fechaEgreso = ($resultado->FechaEgreso)?(new Carbon($resultado->FechaEgreso))->format('d-m-Y'):'';
            $meses = $this->relacionMesesPorCuenta($nroCuenta);
            $respuesta = Array();
            $respuesta["descripcion"] = "F. Ing: $fechaIngreso - F. Egreso: $fechaEgreso - {$resultado->dTipoServicio} - (Estado: {$resultado->estadoCta}) IAFA: {$resultado->dFuenteFinanciamiento}";
            $respuesta["nroHistoria"] = $resultado->NroHistoriaClinica;
            $respuesta["nombrePaciente"] = "{$resultado->ApellidoPaterno} {$resultado->ApellidoMaterno} {$resultado->PrimerNombre} {$resultado->SegundoNombre}";
            $respuesta = collect($respuesta);
            return ['status' => 200, 'message' => 'OK', 'result' => $respuesta, 'meses' => $meses];
        }
        return ['status' => 500, 'message' => 'No se encontró la cuenta', 'result' => Array(), 'meses' => Array()];
    }

    private function reporte_consumo_cuenta_mensual_data($nroCuenta, $nroMes)
    {
        $respuestas = DB::connection("sqlsrv_sigh")->select("SET NOCOUNT ON; exec HGJ_SP_REPORTE_CONSUMO_PACIENTE_CONSOLIDADO ?, ?", [$nroMes, $nroCuenta]);
        return $respuestas;
    }

    public function reporte_consumo_cuenta_pdf(Request $request)
    {
        ini_set("pcre.backtrack_limit", "9999999");
        $idCuenta = $request->nro_cuenta;
        $tipo = $request->tipo;

        if($tipo === 'mensual')
        {
            $nroMes = $request->mes;
            $this->reporte_consumo_cuenta_mensual_pdf($idCuenta, $nroMes);
        }
    }

    public function reporte_consumo_cuenta_mensual_pdf($nroCuenta, $nroMes)
    {
        // Parametros de cabecera de pagina
        $datosEncabezadoPdf = (object)$this->getDatosEncabezadoPdf();

        // Parametros de cabecera del reporte
        $datosCabeceraReporte = (object) $this->getCabeceraReporteConsumoMensual($nroCuenta, $nroMes);

        // --------------------------------------------------------------------------
        // INICIALIZAR REPORTE PDF
        $pdf = new MPDFClass(["margin_top" => 20, "format" => "A4", "title" => "Reporte de consumo mensual por paciente", "orientation" => "landscape"]);

        // AGREGAR PÁGINAS
        $pdf->loadHeaderView('pdf.farmacia.header_landscape', compact('datosEncabezadoPdf'));
        $datos = $this->reporte_consumo_cuenta_mensual_data($nroCuenta, $nroMes);
        $pdf->loadView('pdf.farmacia.consumo_cuenta_mensual', compact('datosCabeceraReporte', 'datos'));

        $pdf->stream();
    }

}
