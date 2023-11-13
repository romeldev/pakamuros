<?php

namespace Modules\Programas\Models;

use App\Models\ModelSIGH;

class ProCatalogoTratamiento extends ModelSIGH {

    protected $table = 'ProCatalogoTratamientos';

    protected $primaryKey = null;

    public $incrementing = true;

    protected $fillable = [
        'IdPrograma',
        'IdProducto',
    ];

    protected $casts = [
        'IdPrograma' => 'integer',
        'IdProducto' => 'integer',
    ];
}
