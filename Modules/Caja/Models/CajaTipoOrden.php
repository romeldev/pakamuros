<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class CajaTipoOrden extends ModelSIGH
{
    protected $table        = "CajasTiposOrden";
    protected $primaryKey   = "IdTipoOrden";

    protected $fillable = [
        "Descripcion",
    ];
}
