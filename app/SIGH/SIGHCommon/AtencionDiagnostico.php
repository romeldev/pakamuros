<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function diagnostico(): BelongsTo
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico');
    }
}
