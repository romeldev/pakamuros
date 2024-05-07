<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ProgramacionProcedimiento extends ModelBase
{
    protected $table = 'cqx_programaciones_procedimientos';

    public $primaryKey = 'IdProgramacionProcedimiento';

    public $timestamps = false;

    protected $fillable = [
        'IdProgramacion',
        'IdProducto',
        'IdDianostico',
        'Tipo',
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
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
