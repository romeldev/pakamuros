<?php

namespace App\Http\Controllers\Farmacia\Reportes;
use App\Classes\JasperHelper;
use App\Classes\MPDFClass;
use App\Exports\IciMensualExport;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use App\Models\Farmacia\IciMensual;
use App\Models\Farmacia\IciMensualCabecera;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PHPJasper\PHPJasper;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IxiMensualController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(["componentes", "buscarPorPeriodo"]);
    }

    public function componentes() : array
    {
        $respuesta              = array();
        $respuesta["periodos"]  = $this->getPeriodos();
        return $respuesta;
    }

    public function buscarPorPeriodo(string $periodo)
    {
        $registros = IciMensualCabecera::where('annomes', $periodo)->orderBy("codigo_pre")->get();
        return $registros;
    }

    private function getPeriodos()
    {
        $periodos = IciMensual::select(DB::raw("distinct annomes as value,
        (select top 1 UPPER(Descripcion) from HIS_Meses
        where IdMes = CAST(RIGHT(annomes, 2) as int)) collate Modern_Spanish_CI_AS+' '+LEFT(annomes, 4) as text"))
            ->orderBy("annomes", "desc")->get();
        return $periodos;
    }

    private function getCabeceraParams() : array
    {
        $cabecera = HelperController::getDatosEncabezadoPdf();
        return [
            "cabecera_nombre" => $cabecera->nombre_establecimiento,
            "cabecera_ruc" => $cabecera->ruc,
            "cabecera_direccion" => $cabecera->direccion,
            "cabecera_generado_por" => $cabecera->usuario,
            "cabecera_path_imagen" => resource_path() . "/jasper/templates/logo.jpg"
        ];
    }

    public function excel(string $periodo, string $codigo, string $tipsum)
    {
        $detalles = IciMensual::where('annomes', $periodo)
            ->where("codigo_pre", $codigo)
            ->where("tipsum", $tipsum)
            ->get();

        return Excel::download(new IciMensualExport($detalles, $periodo), "MENSUAL-$periodo-$codigo-$tipsum.xlsx");
    }

    public function pdf(string $periodo, string $codigo, string $tipsum)
    {
        $jasperObject = new JasperHelper();

        try
        {
            $nombrePlantilla    = "reporte_ici_mensual";
            $parametros         = [
                "annomes" => $periodo,
                "codigo_pre" => $codigo,
                "logo_minsa" => resource_path() . "/jasper/templates/minsa.jpg",
                "logo_sismed" => resource_path() . "/jasper/templates/sismed.png",
            ];
            $archivoGenerado    = $jasperObject->generatePdfWithDB($nombrePlantilla, $parametros);
            $prettyNameFile     =  "reporte_ici_mensual ".date("d.m.Y H_i_s").".pdf";
            return response()->file($archivoGenerado, ['Content-Disposition' => 'inline; filename="'.$prettyNameFile.'"'])->deleteFileAfterSend(true);
        }
        catch (\Exception $e)
        {
            throw new \Exception("Ha ocurrido un error: ".$jasperObject->output());
        }
    }
}
