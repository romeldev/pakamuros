<?php

namespace App\Models\MigracionTarifario;

use Illuminate\Database\Eloquent\Model;

class TarifarioProvisional extends Model
{
    protected $table        = "tarifario_provisional";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "id";
    protected $fillable     = [
        "id",
        "subgrupo",
        "codigo",
        "descrip_larga",
        "exo_igv",
        "precio",
        "migracion_realizada"
    ];
}
