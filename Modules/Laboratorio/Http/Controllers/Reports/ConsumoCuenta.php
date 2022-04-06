<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Classes\MPDFClass;
use App\Helpers\AtencionesHelper;
use App\Models\Auditoria;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConsumoCuenta  extends Controller
{

    public function ConsumoCuenta(Request $request)
    {
        $id_atencion       = $request->cuentas ?? '0';
        $date = (new Carbon($request->mes . "-01"))->format('d-m-Y');
        /**procesamiento de datos */
        $cabecera = $this->cabeceraReporte($date, $id_atencion,  $request->paciente);
        $datos = $this->datos($date, $id_atencion);
        //dd($datos);
        $pdf = new MPDFClass(["margin_top" => 17, "format" => "A4", "title" => "Reporte de consumo mensual por paciente", "orientation" => "landscape"]);
        $pdf->loadHeaderView('laboratorio::reports.pdf.header_landscape');
        $pdf->loadView('laboratorio::reports.pdf.consumo_cuenta_mensual', compact('cabecera', 'datos'));
        return $pdf->stream();

        Auditoria::Registrar(Auth::user()->IdEmpleado, 'OrdenesLaboratorio', 'Genero_Consolidado_Paciente', '', json_encode($request->all()));

    }

    /**
     * Devuelve los datos en bruto del consumo de cuenta mensual
     * @param int $mes
     * @param string $cuentas
     * @return array
     */
    private function datos(string $date, string $cuentas)
    {
        $respuestas = DB::select("SET NOCOUNT ON;EXEC hgj_consolidado_mensual_cuenta ?, ?", ["$cuentas", "$date"]);
        $respuestas = collect($respuestas);
        return $respuestas;
    }


    /**
     * Devuelve datos de cabecera del reporte.
     * Los datos son el tipo de filtro, paciente, cuenta, mes de analisis
     *
     * @param int $nroMes
     * @param string $cuentas
     * @return Object
     */
    private function cabeceraReporte(string $date, string $cuentas, $apellidos_nombres)
    {
        // Definicion de datos que se devolveran
        $cabecera = array(
            "mes" => "",
            "cuentas" => array(),
        );

        // Obtenido de la cuenta
        foreach (explode(",", $cuentas) as $item) {
            $cabecera["cuentas"][] = $item == 0 ? 0 : AtencionesHelper::descripcionCorta($item);
        }

        //Paciente
        $cabecera['paciente'] = $apellidos_nombres;

        // Mes de analisis
        setlocale(LC_ALL, "es_ES");
        Carbon::setLocale('es');
        $dt = new Carbon($date);
        $str_month = $dt->monthName;
        $cabecera["mes"] = $str_month;

        return (object)$cabecera;
    }

    /**
     * Contruye PDF
     * @param $cabecera
     * @param $datos
     */

    private function construir_pdf($cabecera, $datos)
    {
        $pdf = new MPDFClass(["margin_top" => 17, "format" => "A4", "title" => "Reporte de consumo mensual por paciente", "orientation" => "landscape"]);
        $pdf->loadHeaderView('pdf.farmacia.header_landscape');
        $pdf->loadView('pdf.farmacia.consumo_cuenta_mensual', compact('cabecera', 'datos'));
        $pdf->stream();
    }

    /**
     * Devuelve PDF de consumo por cuenta
     * @param Request $request
     */
    public function pdf(Request $request)
    {
        ini_set("pcre.backtrack_limit", "9999999");

        // Setear parametros de consulta
        $tipo       = $request->tipo;
        $cuentas    = $request->cuentas;
        $mes        = $request->mes;

        if ($request->tipo === 'mensual') {
            // Capturar datos de cabecera y detalle (datos)
            $cabecera = $this->cabeceraReporte($mes, $cuentas);
            $datos = $this->datos($mes, $cuentas);
            $this->construir_pdf($cabecera, $datos);
        }
    }

    public function MesesCuenta(Request $request)
    {
        $cuentas       = explode(",",$request->cuentas) ;
        setlocale(LC_ALL, "es_ES");
        Carbon::setLocale('es');

        $ordenes  = DB::table("OrdenesLaboratorio")->selectRaw("MONTH(FechaCreacion) AS [month], YEAR(FechaCreacion) as [year]");
        $ordenes = $ordenes->whereIn('id_atencion',  $cuentas);
        $months = $ordenes->groupByRaw("MONTH(FechaCreacion), YEAR(FechaCreacion)")
        ->orderByRaw("YEAR(FechaCreacion) DESC ,MONTH(FechaCreacion) DESC")
            ->get()->transform(function ($row) {
                $dt = new Carbon("$row->year-$row->month-01");
                $str_month = strtoupper($dt->monthName);
                return (object)[
                    'value' => "$row->year-$row->month",
                    'text'  => "$str_month-$row->year"
                ];
            });
        return compact('months');
    }
}
