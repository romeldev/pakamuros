<?php

namespace Modules\Enfermeria\Models;
use App\Models\ModelBase;

class EstadoAdministracion extends ModelBase
{
    protected $table = "EnfKardexEstadosAdministracion";
    protected $primaryKey = "IdEstado";
    public $timestamps = false;

    protected $fillable = [
        "Descripcion",
        "Representacion",
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstado,
                'text'  => $item->EstadoFmt
            ];
        });
    }

    public function getEstadoFmtAttribute()
    {
        return $this->Descripcion . ' (' . $this->Representacion . ')';
    }
}
