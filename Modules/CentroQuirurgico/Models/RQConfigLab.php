<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQConfigLab extends ModelBase
{
    protected $table        = "CqxRqConfigLab";
    public $timestamps      = false;

    protected $fillable = [
        'Parametro',
        'Codigo'
    ];

    protected $casts = [
        'Codigo' => 'array'
    ];
}
