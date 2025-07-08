<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;

class Liquido extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsLiquido';

    protected $primaryKey = 'IdLiquido';

    public $timestamps = false;


    protected $fillable = [
        'Descripcion',

    ];

    protected $casts = [];
    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdLiquido,
                'text' =>  $row->Descripcion,

            ];
        });
    }
}
