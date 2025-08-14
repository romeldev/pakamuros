<?php

namespace Modules\Imagenologia\Models;

use App\Models\ModelSIGH;

class Centro extends ModelSIGH
{
    protected $table = "RISCentros";
    public $incrementing    = true;
    protected $primaryKey   = "IdCentro";

    protected $fillable = [
        'Nombre',
    ];
}
