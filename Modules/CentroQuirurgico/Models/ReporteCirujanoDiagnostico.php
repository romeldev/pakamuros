<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ReporteCirujanoDiagnostico extends ModelBase
{
    protected $table = 'cqx_reportes_cirujano_diagnosticos';

    public $primaryKey = 'IdCirujanoDiagnostico';
    
    public $timestamps = false;
    
    protected $fillable = [
        'IdReporteCirujano',
        'IdDiagnostico',
        'Contexto',
    ];

    protected $casts = [
        'IdReporteCirujano' => 'integer',
        'IdDiagnostico' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
