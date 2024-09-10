<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Classes\MPDFClass;
use App\Helpers\AtencionesHelper;
use App\Models\Auditoria;
use App\Models\Paciente;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConsolidadoMensualController  extends Controller
{

    public function ConsolidadoExamenesPaciente(Request $request)
    {
        
        $IdPaciente        = $request->IdPaciente ?? '0';
        $paciente = Paciente::find($IdPaciente);
        $apellidos_nombres = needle($paciente)->FullName ?? $request->apellidos_nombres;
        $id_atencion       = $request->id_atencion ?? '0';
        $date = (new Carbon($request->fecha . "-01"))->format('d-m-Y');

        /**procesamiento de datos */
        $cabecera = $this->cabeceraReporte($date, $id_atencion,  $apellidos_nombres);
        $datos = $this->datos($date, $IdPaciente, $apellidos_nombres, $id_atencion);
        //dd($datos);
        $pdf = new MPDFClass(["margin_top" => 17, "format" => "A4", "title" => "Reporte de consumo mensual por paciente", "orientation" => "landscape"]);
        $pdf->loadHeaderView('laboratorio::reports.pdf.header_landscape');
        $pdf->loadView('laboratorio::reports.pdf.consumo_cuenta_mensual', compact('cabecera', 'datos'));
        Auditoria::Registrar(Auth::user()->IdEmpleado, 'OrdenesLaboratorio', 'Genero_Consolidado_Paciente', '', json_encode($request->all()));
        return $pdf->stream();

        /*return (new ConsolidadoMensualPacienteExport())->data($data)
            ->download("CONSOLIDADO MENSUAL DEL PACIENTE $apellidos_nombres" . '.xlsx');*/
    }

    /**
     * Devuelve los datos en bruto del consumo de cuenta mensual
     * @param int $mes
     * @param string $cuentas
     * @return array
     */
    private function datos(string $date, $id_paciente, $apell_nombres, string $cuentas)
    {
        $respuestas = DB::select("SET NOCOUNT ON;EXEC hgj_consolidado_mensual_examenes_por_paciente ?, ?, ?, ?", ["$id_paciente", "$apell_nombres", "$cuentas", "$date"]);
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
}
