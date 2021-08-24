<?php

namespace App\Http\Controllers\Farmacia\Reportes;

use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Farmacia\AtencionController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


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
        if (count($resultado) > 0)
        {
            $resultado = $resultado[0];
            $fechaIngreso = ($resultado->FechaIngreso) ? (new Carbon($resultado->FechaIngreso))->format('d-m-Y') : '';
            $fechaEgreso = ($resultado->FechaEgreso) ? (new Carbon($resultado->FechaEgreso))->format('d-m-Y') : '';
            $meses = $this->relacionMesesPorCuenta($nroCuenta);
            $respuesta = array();
            $respuesta["descripcion"]           = "F. Ing: $fechaIngreso - F. Egreso: $fechaEgreso - {$resultado->dTipoServicio} - (Estado: {$resultado->estadoCta}) IAFA: {$resultado->dFuenteFinanciamiento}";
            $respuesta["nroHistoria"]           = $resultado->NroHistoriaClinica;
            $respuesta["nombrePaciente"]        = "{$resultado->ApellidoPaterno} {$resultado->ApellidoMaterno} {$resultado->PrimerNombre} {$resultado->SegundoNombre}";
            $respuesta["meses"]                 = $meses;
            $respuesta["nroCuentaRelacionada"]  = $this->getNumeroCuentaRelacionada($nroCuenta);;
            $respuesta["lista_atenciones"]      = $this->getListaAtenciones($nroCuenta);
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
        if (count($resultado) > 0)
        {
            $resultado = $resultado[0];
            $idPaciente = $resultado->IdPaciente;
            $atenciones = collect(DB::connection("sqlsrv_sigh")->select("exec HGJ_SP_ATENCIONES_FARMACIA_PORIDPACIENTE ?", [$idPaciente]))
                ->transform(function ($item)
                {
                    $item->value = $item->IdAtencion;
                    $item->text = "{$item->IdAtencion}";
                    return $item;
                });

            if($excluirCuentaOrigen)
            {
                $atenciones = $atenciones->reject(function($item) use ($nroCuenta) {
                    return $item->IdAtencion == $nroCuenta;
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
     * @param int $nroCuenta
     * @param int $nroCuentaRelacionada
     * @return array
     */
    private function relacionMesesPorCuenta(int $nroCuenta, int $nroCuentaRelacionada = 0)
    {
        return DB::connection("sqlsrv_sigh")->select("exec HGJ_SP_FARMACIA_MESES_POR_CUENTA ?", [$nroCuenta]);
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
     * @param int $nroCuenta
     * @param int $nroMes
     * @param int $nroCuentaRelacionada
     * @return array
     */
    private function datos(int $nroCuenta, int $nroMes, int $nroCuentaRelacionada)
    {
        $respuestas = DB::connection("sqlsrv_sigh")->select("SET NOCOUNT ON; exec HGJ_SP_REPORTE_CONSUMO_PACIENTE_CONSOLIDADO ?, ?, ?", [$nroMes, $nroCuenta, $nroCuentaRelacionada]);
        return $respuestas;
    }


    /**
     * Devuelve datos de cabecera del reporte.
     * Los datos son el tipo de filtro, paciente, cuenta, mes de analisis
     *
     * @param int $nroCuenta
     * @param int $nroMes
     * @param int $nroCuentaRelacionada
     * @return Object
     */
    private function cabeceraReporte(int $nroCuenta, int $nroMes, int $nroCuentaRelacionada = 0)
    {
        // Definicion de datos que se devolveran
        $cabecera = array(
            "filtro" => "",
            "paciente" => "",
            "cuenta" => "",
            "referencia" => "",
            "mes" => "",
        );

        $cabecera["filtro"] = "Por N° de cuenta";

        // Obtenidos del $nroCuenta
        $peticion = AtencionController::descripcionCorta($nroCuenta);
        $cabecera["paciente"] = $peticion->descrip_paciente;
        $cabecera["cuenta"] = $peticion->descrip_cuenta;

        // Obtenidos del $nroCuentaRelacionada
        $peticion = AtencionController::descripcionCorta($nroCuentaRelacionada);
        $cabecera["referencia"] = $peticion->descrip_cuenta;

        // Mes de analisis
        $meses = $this->relacionMesesPorCuenta($nroCuenta);

        foreach ($meses as $row) {
            if ($row->mes == $nroMes) {
                $cabecera["mes"] = $row->descrip_mes;
            }
        }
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
        $nroCuenta = $request->nro_cuenta;
        $nroCuentaRelacionada = ($request->incluir_origen == "true") ? $this->getNumeroCuentaRelacionada($nroCuenta) : 0;

        if ($request->tipo === 'mensual') {
            $nroMes = $request->mes;
            // Capturar datos de cabecera y detalle (datos)
            $cabecera = $this->cabeceraReporte($nroCuenta, $nroMes, $nroCuentaRelacionada);
            $datos = $this->datos($nroCuenta, $nroMes, $nroCuentaRelacionada);
            $this->construir_pdf($cabecera, $datos);
        }
    }


}
