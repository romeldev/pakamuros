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
}
