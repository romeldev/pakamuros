<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class AnestesiologoProcedimiento extends ModelBase
{
    protected $table = 'cqx_anestesiologo_procedimientos';

    public $primaryKey = 'IdAnestesiologoProcedimiento';

    public $timestamps = false;

    protected $fillable = [
        'IdReporteAnestesiologo',
        'IdProducto',
        'IdDianostico',
        'Tipo',
    ];

    protected $casts = [
        'IdReporteAnestesiologo' => 'integer',
        'IdProducto' => 'integer',
        'IdDianostico' => 'integer',
    ];

    public function procedimiento()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
