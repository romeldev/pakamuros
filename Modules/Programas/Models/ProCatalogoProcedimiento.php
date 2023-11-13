<?php

namespace Modules\Programas\Models;

use App\Models\ModelSIGH;

class ProCatalogoProcedimiento extends ModelSIGH {

    protected $table = 'ProCatalogoProcedimientos';

    protected $primaryKey = null;

    public $incrementing = true;

    protected $fillable = [
        'IdPrograma',
        'IdDiagnostico',
        'IdProducto',
    ];

    protected $casts = [
        'IdPrograma' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdProducto' => 'integer',
    ];
}
