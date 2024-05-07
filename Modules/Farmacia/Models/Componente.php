<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;

class Componente extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmComponente";
    protected $primaryKey   = "idComponente";

    protected $casts = [
        'idComponente' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->idComponente,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public function getDescripcionAttribute($value)
    {
        return trim($value);
    }

    public function SubComponentes()
    {
        return $this->hasMany(SubComponente::class, 'idComponente', 'idComponente');
    }
}
