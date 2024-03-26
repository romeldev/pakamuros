<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ReporteAcCirugia extends ModelBase
{
    protected $table = 'cqx_reportes_ac_cirugias';

    public $primaryKey = 'IdReporteAcCirugia';
    
    public $timestamps = false;
    
    protected $fillable = [
        'IdReporteAc',
        'IdProducto',
        'IdDiagnostico',
        'Tipo',
        'Contexto',
    ];

    protected $casts = [
        'IdReporteAc' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdProducto' => 'integer',
    ];

    public function cirugia()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }
}
