<?php

namespace App\Http\Controllers\Hospitalizacion\Reportes;
use App\Classes\MPDFClass;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use PHPJasper\PHPJasper;

class CuentasSinCodigoPrestacionController extends Controller
{
    public function compilar(Request $request)
    {
        $nombre = $request->name??"hospitalizacion_cuentasincodigoprestacion";
        $input = resource_path() . "/jasper/templates/{$nombre}.jrxml";
        $jasper = new PHPJasper();
        $jasper->compile($input)->execute();
        return response()->json([
            'status' => '200',
            'msj' => 'Reporte fue compilado satisfactoriamente'
        ]);
    }

    public function pdf(Request $request)
    {
        $nombre = $request->name??"hospitalizacion_cuentasincodigoprestacion";
        $jasper = new PHPJasper();

        try
        {
            $cabecera = HelperController::getDatosEncabezadoPdf();
            $dbConnection = (config('database.connections'))["sqlsrv_sigh"];
            $jdbc_url = "jdbc:sqlserver://{$dbConnection["host"]}:{$dbConnection["port"]};databaseName={$dbConnection["database"]}";
            $jdbc_dir = resource_path() . '/jasper/jdbc';
            $uniqueName = uniqid('r_');
            $input = resource_path() . "/jasper/templates/{$nombre}.jasper";
            $output = base_path() . "/storage/app/public/output_reports/$uniqueName";
            $options = [
                'format' => ['pdf'],
                'locale' => 'es',
                'params' => [
                    "cabecera_nombre" => $cabecera->nombre_establecimiento,
                    "cabecera_ruc" => $cabecera->ruc,
                    "cabecera_direccion" => $cabecera->direccion,
                    "cabecera_generado_por" => $cabecera->usuario,
                ],
                'db_connection' => HelperController::getDBConnectionForJasper()
            ];

            $jasper->process($input, $output, $options)->execute();

            $pathToFile = base_path() .
                "/storage/app/public/output_reports/$uniqueName.pdf";
            return response()->file($pathToFile)->deleteFileAfterSend(true);
        }
        catch (\Exception $e)
        {
            throw new \Exception("Un error ha ocurrido: ".$jasper->output());
        }
    }


}
