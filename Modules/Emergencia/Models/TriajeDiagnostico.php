<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\SIGHModels\Common\Diagnostico;
use App\SIGH\SIGHModels\Maestra\SubClasificacionDx;


class TriajeDiagnostico extends ModelBase {
    protected $table = "em_triaje_diagnosticos";

    protected $primaryKey = null;

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdTriaje',
        'IdDiagnostico',
        'IdSubclasificacionDx',
    ];

    protected $casts = [
        'IdTriaje' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subclasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }
}
