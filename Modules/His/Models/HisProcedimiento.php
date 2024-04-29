<?php

namespace Modules\His\Models;

use App\Models\ModelSIGH;

class HisProcedimiento extends ModelSIGH
{
    protected $table = 'HisProcedimientos';
    protected $primaryKey   = "Id";
    public $timestamps      = false;

    protected $fillable = [
        "IdHis",
        "Codigo",
        "TipoDx",
        "Orden",
        "IdHisLab",
        "IdHisLab2",
        "IdHisLab3"
    ];

    public $casts = [
        'IdHis'     => 'integer',
        'Orden'     => 'integer',
        'IdHisLab'  => 'integer',
        'IdHisLab2' => 'integer',
        'IdHisLab3' => 'integer',
    ];


}
