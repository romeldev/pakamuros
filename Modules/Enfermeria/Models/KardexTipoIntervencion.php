<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Illuminate\Database\Eloquent\SoftDeletes;

class KardexTipoIntervencion extends ModelBase
{
    use SoftDeletes;
    protected $table = 'SISJAEN.dbo.EnfKardexTiposIntervenciones';
    protected $primaryKey = 'IdTipoIntervencion';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'Estado',
        'RequiereResultado',
        'RequiereFrecuencia',
    ];

    protected $casts = [
        'Estado' => 'boolean',
        'RequiereResultado' => 'boolean',
        'RequiereFrecuencia' => 'boolean',
    ];

}
