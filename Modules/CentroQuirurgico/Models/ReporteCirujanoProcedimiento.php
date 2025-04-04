<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ReporteCirujanoProcedimiento extends ModelBase
{
    protected $table = 'cqx_reportes_cirujano_procedimientos';

    public $primaryKey = 'IdCirujanoProcedimiento';
    
    public $timestamps = false;
    
    protected $fillable = [
        'IdReporteCirujano',
        'IdProducto',
        'IdDiagnostico',
        'Tipo',
    ];

    protected $casts = [
        'IdReporteCirujano' => 'integer',
        'IdProducto' => 'integer',
        'IdDiagnostico' => 'integer',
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
