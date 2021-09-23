<?php

namespace Modules\Hospitalizacion\Http\Controllers\Reportes;
use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RelacionCamasController extends Controller
{
    public function index()
    {
        $resultados = Array();
        $resultados["servicios"] = $this->serviciosListado();
        return $resultados;
    }

    private function serviciosListado()
    {
        return DB::connection("sqlsrv_sigh")->select("exec ServiciosSeleccionarPorTipoV2debb 3,' idEstado= 1'");
    }

    private function datos($tipoConsulta, $idServicio)
    {
        return DB::connection("sqlsrv_sigh")->select("exec HGJ_SP_CamasSeleccionarDisponibilidadPorServicioUbicacionActualHospitalizacion ?, ?", [$tipoConsulta, $idServicio]);
    }

    public function reporte(Request $request)
    {
        // Inputs de entrada
        $totalServicios = $request->total_servicios=="true";
        $servicioSeleccionado = $request->servicio_seleccionado=="null"?0:$request->servicio_seleccionado;
        $tipoConsulta = $totalServicios?'T':'S';

        // Datos del reporte
        $cabecera   = ReporteHelperController::getDatosEncabezadoPdf();
        $datos      = collect($this->datos($tipoConsulta, $servicioSeleccionado??0));

        $datos = $datos->groupBy(['NombreServicio']);

        // Construir reporte en PDF
        $this->construirReporte($cabecera, $datos);

    }

    private function construirReporte($cabecera, $datos)
    {
        ini_set("pcre.backtrack_limit", "9999999");
        $pdf = new MPDFClass(["margin_top" => 22, "format" => "A4", "title" => "Relación de camas disponibles", "orientation" => "portrait"]);
        $pdf->loadHeaderView('pdf.hospitalizacion.header', compact('cabecera'));
        $pdf->loadView('pdf.hospitalizacion.relacion_camas', compact('datos'));
        $pdf->stream();

    }


}
