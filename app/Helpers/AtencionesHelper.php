<?php
namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class AtencionesHelper
{
    public static function descripcionCorta($idCuenta)
    {
        return DB::connection("sqlsrv_sigh")->select("exec HGJ_SP_DESCRIPCION_ATENCION ?", [$idCuenta])[0];
    }
}
