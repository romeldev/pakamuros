<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use Modules\Common\Models\Empleado;

class CondicionTrabajo extends ModelSIGH {

    protected $table = 'TiposCondicionTrabajo';

    protected $primaryKey = 'IdCondicionTrabajo';

    protected $fillable = ['Descripcion', 'IdCondicionHis', 'Estado'];

    protected $casts = [
        'Estado' => 'boolean',
        'IdCondicionHis' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionTrabajo,
                'text'  => $item->Descripcion
            ];
        });
    }
    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'IdCondicionTrabajo', 'IdCondicionTrabajo');
    }

}
