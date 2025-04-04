<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ReporteCirujanoDrenaje extends ModelBase
{
    protected $table = 'cqx_reportes_cirujano_drenajes';

    public $primaryKey = 'IdCirujanoDrenaje';
    
    public $timestamps = false;
    
    protected $fillable = [
        'IdReporteCirujano',
        'IdTipoDrenaje',
        'Cantidad',
        'Observacion',
        'Context',
    ];

    protected $casts = [
        'IdReporteCirujano' => 'integer',
        'IdTipoDrenaje' => 'integer',
        'Cantidad' => 'integer',
    ];

    public function drenaje()
    {
        return $this->belongsTo(TipoDrenaje::class, 'IdTipoDrenaje', 'IdTipoDrenaje')->withDefault();
    }
}
