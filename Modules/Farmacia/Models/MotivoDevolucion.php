<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class MotivoDevolucion extends ModelSIGH
{
    protected $table        = "FarmMotivosDevoluciones";
    protected $primaryKey   = 'IdMotivoDevolucion';

    protected $fillable = [
        'Descripcion',
        'Abreviatura',
        'Activo',
    ];

    protected $casts = [
        'Activo' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdMotivoDevolucion,
                'text'  => $item->Text,
            ];
        });
    }

    public function getTextAttribute()
    {
        return "$this->Descripcion ($this->Abreviatura)";
    }
}
