<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ProgramacionDiagnostico extends ModelBase
{
    protected $table = 'cqx_programaciones_diagnosticos';

    public $primaryKey = 'IdProgramacionDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'IdProgramacion',
        'IdDiagnostico',
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'IdDiagnostico' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
