<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Classes\MPDFClass;
use App\Helpers\AtencionesHelper;
use App\Models\Auditoria;
use App\Models\Paciente;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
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
        $tiposFinan = $request->tiposfinanciamiento;
        if (!isset($tiposFinan)) {
            $raw_tf = $this->tipoFinanciamientoPorCuenta($id_atencion);
            $list = [];
            foreach ($raw_tf as $tf) {
                $list[] = $tf['value'];
            }
            $tiposFinan = implode(",", $list);
        }
        $paciente = Paciente::whereHas('atenciones', function ($query) use ($id_atencion) {
            $query->whereIn('IdCuentaAtencion',  explode(',', $id_atencion));
        })->first();
        $apellidos_nombres = needle($paciente)->fullName ?? $request->paciente;
        /**procesamiento de datos */
        $cabecera = $this->cabeceraReporte($date, $id_atencion,  $apellidos_nombres, $tiposFinan);
        $datos = $this->datos($date, $id_atencion, $tiposFinan);
        //dd($datos);
        $pdf = new MPDFClass(["margin_top" => 17, "format" => "A4", "title" => "Reporte de consumo mensual por paciente", "orientation" => "landscape"]);
        $pdf->loadHeaderView('laboratorio::reports.pdf.header_landscape');
        $pdf->loadView('laboratorio::reports.pdf.consumo_cuenta_mensual', compact('cabecera', 'datos'));
        Auditoria::Registrar(Auth::user()->IdEmpleado, 'OrdenesLaboratorio', 'Genero_Consolidado_Paciente', '', json_encode($request->all()));
        return $pdf->stream();
    }

    /**
     * Devuelve los datos en bruto del consumo de cuenta mensual
     * @param int $mes
     * @param string $cuentas
     * @return array
     */
    private function datos(string $date, string $cuentas, string $tiposfinanciamiento)
    {
        $respuestas = DB::select("SET NOCOUNT ON;EXEC hgj_consolidado_mensual_cuenta ?, ?, ?", ["$cuentas", "$date", "$tiposfinanciamiento"]);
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
    private function cabeceraReporte(string $date, string $cuentas, $apellidos_nombres, string $tiposfinanciamiento)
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
        $cabecera['tiposFinancimiento'] = FuenteFinanciamiento::whereIn('IdFuenteFinanciamiento', explode(",", $tiposfinanciamiento))
            ->get()->pluck('Descripcion')->implode(", ");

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
        $tiposFinan = $request->tiposfinanciamiento;
        if (!isset($tiposFinan)) {
            $raw_tf = $this->tipoFinanciamientoPorCuenta($cuentas);
            $list = [];
            foreach ($raw_tf as $tf) {
                $list[] = $tf['value'];
            }
            $tiposFinan = implode(",", $list);
        }

        if ($request->tipo === 'mensual') {
            // Capturar datos de cabecera y detalle (datos)
            $cabecera = $this->cabeceraReporte($mes, $cuentas, "");
            $datos = $this->datos($mes, $cuentas, $tiposFinan);
            $this->construir_pdf($cabecera, $datos);
        }
    }

    public function MesesCuenta(Request $request)
    {
        $months = $this->relacionMesesPorCuenta($request->cuentas);
        return compact('months');
    }
    /**
     * Devuelve la informacion de una cuenta en formato amigable para mostrarse en vista
     * @access public
     * @param Request $request
     * @return array
     */

    public function componentes(Request $request)
    {
        // Buscar datos asociados a la atencion
        $nroCuenta = $request->nroCuenta;
        $resultado = DB::connection("sqlsrv_sigh")->select("exec atencionesSelecionarPorCuenta ?", [$nroCuenta]);

        // Si se encuentran datos de la cuenta
        if (count($resultado) > 0) {
            $resultado = $resultado[0];
            $fechaIngreso = ($resultado->FechaIngreso) ? (new Carbon($resultado->FechaIngreso))->format('d-m-Y') : '';
            $fechaEgreso = ($resultado->FechaEgreso) ? (new Carbon($resultado->FechaEgreso))->format('d-m-Y') : '';
            $meses = $this->relacionMesesPorCuenta($nroCuenta);
            $respuesta = array();
            $respuesta["descripcion"]           = "F. Ing: $fechaIngreso - F. Egreso: $fechaEgreso - {$resultado->dTipoServicio} - (Estado: {$resultado->estadoCta}) IAFA: {$resultado->dFuenteFinanciamiento}";
            $respuesta["nroHistoria"]           = $resultado->NroHistoriaClinica;
            $respuesta["nombrePaciente"]        = "{$resultado->ApellidoPaterno} {$resultado->ApellidoMaterno} {$resultado->PrimerNombre} {$resultado->SegundoNombre}";
            $respuesta["meses"]                 = $meses;
            $respuesta["nroCuentaRelacionada"]  = [];
            //$respuesta["nroCuentaRelacionada"]  = $this->getNumeroCuentaRelacionada($nroCuenta);;
            $respuesta["lista_atenciones"]      = $this->getListaAtenciones($nroCuenta);
            $respuesta["tiposFinanciamientos"]  = $this->tipoFinanciamientoPorCuenta($nroCuenta);
            $respuesta                          = collect($respuesta);
            return ['status' => 200, 'message' => 'OK', 'result' => $respuesta];
        }
        return ['status' => 500, 'message' => 'No se encontró la cuenta', 'result' => array()];
    }
    private function relacionMesesPorCuenta(string $str_cuentas)
    {
        $cuentas       = explode(",", $str_cuentas);
        setlocale(LC_ALL, "es_ES");
        Carbon::setLocale('es');

        $ordenes  = DB::table("OrdenesLaboratorio")->selectRaw("MONTH(FechaCreacion) AS [month], YEAR(FechaCreacion) as [year]");
        $ordenes = $ordenes->whereIn('id_atencion',  $cuentas);
        return $ordenes->groupByRaw("MONTH(FechaCreacion), YEAR(FechaCreacion)")
            ->orderByRaw("YEAR(FechaCreacion) DESC ,MONTH(FechaCreacion) DESC")
            ->get()->transform(function ($row) {
                $dt = new Carbon("$row->year-$row->month-01");
                $str_month = strtoupper($dt->monthName);
                return (object)[
                    'value' => "$row->year-$row->month",
                    'text'  => "$str_month-$row->year"
                ];
            });
    }
    /**
     * Devuelve el numero de cuenta de emergencia/CE asociado al numero de cuenta
     * @param int $nroCuenta
     * @return int
     */
    private function getNumeroCuentaRelacionada(int $nroCuenta)
    {
        return (int)DB::connection("sqlsrv_sigh")->select(DB::raw("select COALESCE(idAtencionEmeg_CE, 0) as IdCuenta from AtencionesDatosAdicionales where idAtencion = ?"), [$nroCuenta])[0]->IdCuenta;
    }
    /**
     * Lista de atenciones asociadas a una cuenta
     * @param int $nroCuenta
     * @param bool $excluirCuentaOrigen
     * @return array|\Illuminate\Support\Collection
     */
    public function getListaAtenciones(int $nroCuenta, bool $excluirCuentaOrigen = true)
    {
        $resultado = DB::connection("sqlsrv_sigh")->select("exec atencionesSelecionarPorCuenta ?", [$nroCuenta]);
        if (count($resultado) > 0) {
            $resultado = $resultado[0];
            $idPaciente = $resultado->IdPaciente;
            $atenciones = collect(DB::select("exec HGJ_SP_ATENCIONES_LABORATORIO_PORIDPACIENTE ?", [$idPaciente]))
                ->transform(function ($item) {
                    $item->value = $item->IdCuentaAtencion;
                    $item->text = "{$item->IdCuentaAtencion}";
                    return $item;
                });

            if ($excluirCuentaOrigen) {
                $atenciones = $atenciones->reject(function ($item) use ($nroCuenta) {
                    return $item->IdCuentaAtencion == $nroCuenta;
                });
                $atenciones = $atenciones->values()->all();
            }

            return $atenciones;
        }
        return array();
    }
    public function buscarPorPacienteId(Request $request)
    {
        $idPaciente = $request->parametro;
        $atenciones = DB::select("exec HGJ_SP_ATENCIONES_LABORATORIO_PORIDPACIENTE ?", [$idPaciente]);

        if (count($atenciones) > 0) {
            return ['status' => 200, 'message' => 'OK', 'atenciones' => $atenciones];
        } else {
            return ['status' => 200, 'message' => 'No se encuentran atenciones registrado', 'atenciones' => $atenciones];
        }
    }

    /**
     * Devuelve relacion de tipos de financiamiento usados por numero de cuenta
     * @access private
     * @param string $cuentas
     * @return array
     */
    private function tipoFinanciamientoPorCuenta(string $nroCuentas)
    {
        $nroCuenta = explode(",", $nroCuentas);
        $fuentes = FuenteFinanciamiento::whereIn('IdFuenteFinanciamiento', function ($query) use ($nroCuenta) {
            $query->select('IdTipoSeguro')
                ->from('SISJAEN.dbo.OrdenesLaboratorio')
                ->whereIn('id_atencion', $nroCuenta);
        })->get();
        $process = $fuentes->transform(function ($item) {
            return [
                'value' => $item->IdFuenteFinanciamiento,
                'text'  => $item->Descripcion
            ];
        });
        return $process;
    }
}
