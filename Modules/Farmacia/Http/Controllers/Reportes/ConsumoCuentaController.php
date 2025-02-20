<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;
use App\Models\Configuracion\TiposFinanciamiento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Controllers\AtencionController;

class ConsumoCuentaController extends Controller
{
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
            // $respuesta["nroCuentaRelacionada"]  = $this->getNumeroCuentaRelacionada($nroCuenta);;
            $respuesta["nroCuentaRelacionada"]  = [];
            $respuesta["lista_atenciones"]      = $this->getListaAtenciones($nroCuenta);
            $respuesta["tipos_financiamiento"]  = $this->tipoFinanciamientoPorCuenta($nroCuenta);
            $respuesta                          = collect($respuesta);
            return ['status' => 200, 'message' => 'OK', 'result' => $respuesta];
        }
        return ['status' => 500, 'message' => 'No se encontró la cuenta', 'result' => array()];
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
            $atenciones = collect(DB::select("exec HGJ_FARM_ATENCIONES_POR_IDPACIENTE ?", [$idPaciente]))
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

    /**
     * Devuelve relacion de meses que tienen descarga de medicamento por numero de cuenta
     * @access private
     * @param string $cuentas
     * @return array
     */
    public function relacionMesesPorCuenta(string $cuentas)
    {
        return DB::select("exec HGJ_FARM_MESES_POR_CUENTA ?", [$cuentas]);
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
     * Devuelve los datos en bruto del consumo de cuenta mensual
     * @param int $mes
     * @param string $cuentas
     * @return array
     */
    private function datos(int $mes, string $cuentas, string $tiposfinanciamiento)
    {
        $respuestas = DB::select("SET NOCOUNT ON; exec HGJ_FARM_CONSUMO_PACIENTE_CONSOLIDADO ?, ?, ?", [$mes, "$cuentas", "$tiposfinanciamiento"]);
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
    private function cabeceraReporte(int $nroMes, string $cuentas, string $tiposfinanciamiento)
    {
        // Definicion de datos que se devolveran
        $cabecera = array(
            "mes" => "",
            "cuentas" => array(),
            "tiposFinancimiento" => array(),
        );

        // Obtenido de la cuenta
        foreach (explode(",", $cuentas) as $item) {
            $cabecera["cuentas"][] = AtencionController::descripcionCorta($item);
        }

        $cabecera['tiposFinancimiento'] = TiposFinanciamiento::whereIn('IdTipoFinanciamiento', explode(",", $tiposfinanciamiento))
            ->get()->pluck('Descripcion')->toArray();
        $cabecera['tiposFinancimiento'] = implode(", ", $cabecera['tiposFinancimiento']);

        // Mes de analisis
        $meses = $this->relacionMesesPorCuenta($cuentas);
        $cabecera["mes"] = (collect($meses))->where('mes', $nroMes)->first()->descrip_mes;

        return (object)$cabecera;
    }

    /**
     * Contruye PDF
     * @param $cabecera
     * @param $datos
     */

    private function construir_pdf($cabecera, $datos)
    {
        $pdf = new MPDFClass(["margin_top" => 2, "format" => "A4", "title" => "Reporte de consumo mensual por paciente", "orientation" => "landscape"]);
        // $pdf->loadHeaderView('pdf.common.header_landscape'); //pdf.farmacia.header_landscape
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
        $tiposfinanciamiento        = $request->tiposfinanciamiento;
        if (!isset($tiposfinanciamiento)) {
            $raw_tf = $this->tipoFinanciamientoPorCuenta($cuentas);
            $list = [];
            foreach ($raw_tf as $tf) {
                $list[] = $tf['value'];
            }
            $tiposfinanciamiento = implode(",", $list);
        }

        if ($request->tipo === 'mensual') {
            // Capturar datos de cabecera y detalle (datos)
            $cabecera = $this->cabeceraReporte($mes, $cuentas, $tiposfinanciamiento);
            $datos = $this->datos($mes, $cuentas, $tiposfinanciamiento);
            $this->construir_pdf($cabecera, $datos);
        }
    }

    /**
     * Devuelve relacion de tipos de financiamiento usados por numero de cuenta
     * @access private
     * @param string $cuentas
     * @return array
     */
    public function tipoFinanciamientoPorCuenta(string $nroCuentas)
    {
        $nroCuenta = explode(",", $nroCuentas);
        $fuentes = TiposFinanciamiento::whereIn('IdTipoFinanciamiento', function ($query) use ($nroCuenta) {
            $query->select('idTipoFinanciamiento')
                ->from('farmMovimientoVentas')
                ->whereIn('idCuentaAtencion', $nroCuenta);
        })->get();
        $process = $fuentes->transform(function ($item) {
            return [
                'value' => $item->IdTipoFinanciamiento,
                'text'  => $item->Descripcion
            ];
        });
        return $process;
    }
}
