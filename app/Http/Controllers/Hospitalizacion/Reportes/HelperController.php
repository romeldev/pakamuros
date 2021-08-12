<?php

namespace App\Http\Controllers\Hospitalizacion\Reportes;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HelperController extends Controller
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
}
