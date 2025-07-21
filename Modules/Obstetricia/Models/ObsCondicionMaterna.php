<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Paciente;

class ObsCondicionMaterna extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsCondicionMaterna';

    protected $primaryKey = 'IdCondicionMaterna';

    public $timestamps = false;


    protected $fillable = [
        'Descripcion',

    ];

    protected $casts = [];
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionMaterna,
                'text'  => $item->Descripcion
            ];
        });
    }
}
