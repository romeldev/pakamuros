<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ReporteAcDiagnostico extends ModelBase
{
    protected $table = 'cqx_reportes_ac_diagnosticos';

    public $primaryKey = 'IdReporteAcDiagnostico';
    
    public $timestamps = false;
    
    protected $fillable = [
        'IdReporteAc',
        'IdDiagnostico',
        'Contexto',
    ];

    protected $casts = [
        'IdReporteAc' => 'integer',
        'IdDiagnostico' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
