<?php

namespace Modules\Hospitalizacion\Http\Controllers\Reportes;
use App\Classes\JasperHelper;
use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use PHPJasper\PHPJasper;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CuentasSinCodigoPrestacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function getCabeceraParams() : array
    {
        $cabecera = ReporteHelperController::getDatosEncabezadoPdf();
        return [
            "cabecera_nombre" => $cabecera->nombre_establecimiento,
            "cabecera_ruc" => $cabecera->ruc,
            "cabecera_direccion" => $cabecera->direccion,
            "cabecera_generado_por" => $cabecera->usuario,
            "cabecera_path_imagen" => resource_path() . "/jasper/templates/logo.jpg"
        ];
    }

    public function pdf()
    {
        $jasperObject = new JasperHelper();

        try
        {
            $nombrePlantilla    = "hospitalizacion_cuentasincodigoprestacion";
            $parametros         = $this->getCabeceraParams();
            $archivoGenerado    = $jasperObject->generatePdfWithDB($nombrePlantilla, $parametros);
            $prettyNameFile     =  "cuentas_sin_cod_prestacion ".date("d.m.Y H_i_s").".pdf";
            return response()->file($archivoGenerado, ['Content-Disposition' => 'inline; filename="'.$prettyNameFile.'"'])->deleteFileAfterSend(true);
        }
        catch (\Exception $e)
        {
            throw new \Exception("Ha ocurrido un error: ".$jasperObject->output());
        }
    }
}
