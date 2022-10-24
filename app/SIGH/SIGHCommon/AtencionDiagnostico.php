<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\SubClasificacionDx;


class AtencionDiagnostico extends ModelSIGH {
    protected $table = 'AtencionesDiagnosticos';

    protected $primaryKey = 'IdAtencionDiagnostico';

    protected $fillable = [
        'IdAtencion',
        'IdClasificacionDx',
        'IdDiagnostico',
        'IdSubclasificacionDx',
        'labConfHIS',
        'GrupoHIS',
        'SubGrupoHIS',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdClasificacionDx' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }
}
