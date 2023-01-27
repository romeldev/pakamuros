<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Maestra\SubClasificacionDx;


class InterconsultaDiagnostico extends ModelBase {

    protected $table = "interconsulta_diagnosticos";

    protected $primaryKey = null;

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdInterconsulta',
        'IdDiagnostico',
        'IdSubclasificacionDx',
    ];

    protected $casts = [
        'IdInterconsulta' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subclasificacion()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }
}
