<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;

class Olor extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsOlor';

    protected $primaryKey = 'IdOlor';

    public $timestamps = false;


    protected $fillable = [
        'Descripcion',

    ];

    protected $casts = [];
    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdOlor,
                'text' =>  $row->Descripcion,

            ];
        });
    }
}
