<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FactCatalogoPaquete extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table = 'FactCatalogoPaquete';
    protected $primaryKey = 'idFactPaquete';
    public $incrementing = false;

    public static function getPerfilesReporteConsumo()
    {
        $query =    "select distinct p.idFactPaquete, p.Descripcion
                    from FactCatalogoPaquete p
                    where p.idFactPaquete in (select valorInt from SISJAEN.dbo.h_farmacia_config where clave = 'REPORTE_PERFIL' and tipo = 'int')";
        return DB::connection("sqlsrv_sigh")->select($query);
    }

}
