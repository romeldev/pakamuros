<?php

namespace Modules\Hospitalizacion\Http\Controllers\Reportes;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReporteHelperController extends Controller
{
    public static function getDatosEncabezadoPdf()
    {
        $cabecera = array();
        $cabecera["nombre_establecimiento"] = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 205")[0]->ValorTexto;
        $cabecera["ruc"]                    = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 339")[0]->ValorTexto;
        $cabecera["direccion"]              = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 206")[0]->ValorTexto;
        $cabecera["usuario"]                = Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;
        return (Object) $cabecera;
    }

    public static function getDBConnectionForJasper()
    {
        $dbConnection = (config('database.connections'))["sqlsrv_sigh"];
        $jdbc_url = "jdbc:sqlserver://{$dbConnection["host"]}:{$dbConnection["port"]};databaseName={$dbConnection["database"]}";
        $jdbc_dir = resource_path() . '/jasper/jdbc';
        $arrayConnection = [
            'driver' => "generic",
            'username' => $dbConnection["username"],
            'password' => $dbConnection["password"],
            'host' => $dbConnection["host"],
            'database' => $dbConnection["database"],
            'port' => $dbConnection["port"],
            'jdbc_driver' => 'com.microsoft.sqlserver.jdbc.SQLServerDriver',
            'jdbc_url' => $jdbc_url,
//            'jdbc_dir' => $jdbc_dir
        ];
        return $arrayConnection;
    }
}
