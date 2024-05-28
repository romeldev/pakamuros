<?php
namespace App\Models\Authorization;

use App\Models\ModelSIGH;

class Reporte extends ModelSIGH {

    protected $table = "ListBarReporte";

    protected $primaryKey = 'idReporte';

    protected $fillable = [
        'Reporte',
        'id_MenuReporte',
        'MODULO',
    ];
}
