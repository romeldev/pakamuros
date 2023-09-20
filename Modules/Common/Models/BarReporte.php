<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class BarReporte extends ModelSIGH {

    protected $table = "ListBarReporte";

    protected $primaryKey = 'idReporte';

    protected $fillable = [
        'Reporte',
        'id_MenuReporte',
        'MODULO',
    ];

    protected $casts  = [
    ];
}
