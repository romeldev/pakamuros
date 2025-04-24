<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class AnestesiologoDiagnostico extends ModelBase
{
    protected $table = 'cqx_anestesiologo_diagnosticos';

    public $primaryKey = 'IdAnestesiologoDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'IdReporteAnestesiologo',
        'IdDiagnostico',
    ];

    protected $casts = [
        'IdReporteAnestesiologo' => 'integer',
        'IdDiagnostico' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
