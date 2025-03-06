<?php

namespace App\Helpers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PDFHelper
{
    public static function getDatosEncabezadoPdf()
    {
        $cabecera = array();
        $cabecera["nombre_establecimiento"] = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 205")[0]->ValorTexto;
        $cabecera["ruc"]                    = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 339")[0]->ValorTexto;
        $cabecera["direccion"]              = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 206")[0]->ValorTexto;
        $cabecera["telefono"]              = DB::connection("sqlsrv_sigh")->select("exec ParametrosSeleccionarPorId 207")[0]->ValorTexto;
        $cabecera["usuario"]                = optional(getUserAuth())->ApellidosNombres;
        return (Object) $cabecera;
    }
}
