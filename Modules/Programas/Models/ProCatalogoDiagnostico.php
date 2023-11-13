<?php

namespace Modules\Programas\Models;

use App\Models\ModelSIGH;

class ProCatalogoDiagnostico extends ModelSIGH {

    protected $table = 'ProCatalogoDiagnosticos';

    protected $primaryKey = null;

    public $incrementing = true;

    protected $fillable = [
        'IdPrograma',
        'IdDiagnostico',
    ];

    protected $casts = [
        'IdPrograma' => 'integer',
        'IdDiagnostico' => 'integer',
    ];
}
