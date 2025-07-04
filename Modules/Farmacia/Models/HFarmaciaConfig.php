<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class HFarmaciaConfig extends ModelSIGH
{
    protected $table        = "SISJAEN.dbo.h_farmacia_config";

    protected $attributes = [
        'clave',
        'descripcion',
        'tipo',
        'valorTexto',
        'valorInt',
        'valorFloat',
    ];
}
