<?php

namespace App\Http\Controllers\Hospitalizacion\Reportes;
use App\Classes\JasperHelper;
use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use PHPJasper\PHPJasper;

class CuentasSinCodigoPrestacionController extends Controller
{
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

    public function pdf()
    {
        $jasperObject = new JasperHelper();

        try
        {
            $nombrePlantilla = "hospitalizacion_cuentasincodigoprestacion";
            $parametros  = $this->getCabeceraParams();
            $archivoGenerado = $jasperObject->generatePdfWithDB($nombrePlantilla, $parametros);
            return response()->file($archivoGenerado)->deleteFileAfterSend(true);
        }
        catch (\Exception $e)
        {
            throw new \Exception("Ha ocurrido un error: ".$jasperObject->output());
        }
    }
}
