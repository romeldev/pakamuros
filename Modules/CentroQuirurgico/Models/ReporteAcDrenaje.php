<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ReporteAcDrenaje extends ModelBase
{
    protected $table = 'cqx_reportes_ac_drenajes';

    public $primaryKey = 'IdReporteAcDrenaje';
    
    public $timestamps = false;
    
    protected $fillable = [
        'IdReporteAc',
        'IdTipoDrenaje',
        'Cantidad',
        'Observacion',
        'Context',
    ];

    protected $casts = [
        'IdReporteAc' => 'integer',
        'IdTipoDrenaje' => 'integer',
        'Cantidad' => 'integer',
    ];

    public function tipoDrenaje()
    {
        return $this->belongsTo(TipoDrenaje::class, 'IdTipoDrenaje', 'IdTipoDrenaje')->withDefault();
    }
}
