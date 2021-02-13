<?php

namespace App\Models\Sis;
use Illuminate\Database\Eloquent\Model;

class HGJMantenimientoSisFiliacion extends Model
{
    protected $connection   = "sqlsrv_sigh_externa";
    protected $table        = "HGJ_MANTENIMIENTO_SISFILIACION";
    public $timestamps      = false;
    protected $primaryKey   = "id";
    protected $dates        = ["fecha"];
    protected $fillable     = [
        "id",
        "idSiasis",
        "aplica_nrodoc",
        "ejecutado",
        "estado_nrodoc",
        "estado_contrato",
        "fecha"
    ];
}
