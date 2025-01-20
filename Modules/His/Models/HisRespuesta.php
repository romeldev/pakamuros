<?php

namespace Modules\His\Models;

use App\Models\ModelBase;

class HisRespuesta extends ModelBase
{
    protected $table = 'HisRespuesta';
    protected $primaryKey   = "Id";
    public $timestamps      = false;

    protected $fillable = [
        "Trama",
        "Respuesta",
    ];

    public $casts = [
    ];

}
