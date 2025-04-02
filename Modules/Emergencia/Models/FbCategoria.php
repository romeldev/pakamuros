<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;

class FbCategoria extends ModelBase
{
    protected $table = 'FbCategorias';

    protected $primaryKey = 'Id';

    public $incrementing = false;

    protected $fillable = [
        'Descripcion',
        'Activo',
    ];

    protected $casts = [
        'Activo' => 'boolean',
    ];

}